<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Models\FacultyAssignSubject;
    use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;
    use Domain\Aggregate\AcademicDepartment\Repository\IAcademicDepartmentRepository;
    use Domain\Aggregate\Faculty\Entity\CoursesTaught;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;

    class FacultySubjectAssignController extends Controller
    {

        protected IAcademicDepartmentRepository $academicDepartmentRepository;
        protected IFacultyRepository $facultyRepository;

        public function __construct(IAcademicDepartmentRepository $academicDepartmentRepository, IFacultyRepository $facultyRepository)
        {
            $this->academicDepartmentRepository = $academicDepartmentRepository;
            $this->facultyRepository            = $facultyRepository;
        }


        public function create()
        {
            $id = request()->input('faculty-id');

            $subjects = $this->academicDepartmentRepository->getAllSubjectDropDown();

            return view('faculty-subject-assign.create')->with([
                'id'       => $id,
                'subjects' => $subjects
            ]);
        }

        public function store(Request $req): RedirectResponse
        {
            $val = Validator::make($req->all(), [
                'subject'    => 'required',
                'faculty_id' => 'required'
            ]);
            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }
            $faculty_id = request()->input('faculty_id');
            $subject_id = request()->input('subject');

            FacultyAssignSubject::create([
                'subject_id' => $subject_id,
                'faculty_id' => $faculty_id
            ]);

            return Redirect::to('faculty-info?id=' . $faculty_id)
                ->with('alert-success', 'Courses Taught added successfully.');

        }

        public function destroy($id)
        {

            FacultyAssignSubject::destroy($id);

            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Delete faculty subject taught.'
            ]));


            return response()->json([
                'success' => true
            ]);

        }


    }
