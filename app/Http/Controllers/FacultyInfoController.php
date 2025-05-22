<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Models\Faculty;
    use App\Models\FacultyDegree;
    use App\Models\FacultyProfessionalMembership;
    use App\Models\FacultyTrainingSeminar;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Repository\IDepartmentRepository;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;

    class FacultyInfoController extends Controller
    {

        protected IDepartmentRepository $departmentRepository;
        protected IFacultyRepository $facultyRepository;


        public function __construct(IDepartmentRepository $departmentRepository, IFacultyRepository $facultyRepository)
        {
            $this->departmentRepository = $departmentRepository;
            $this->facultyRepository    = $facultyRepository;
        }


        public function index()
        {
            $id = request()->input('id');

            $departments = $this->departmentRepository->all()->mapWithKeys(function ($i) {
                return [$i->id => $i->code];
            });

            $degrees = $this->facultyRepository->getAllAcademicDegrees()->mapWithKeys(function ($i) {
                return [$i->id => $i->getDegree()];
            });

            $faculty          = Faculty::with([
                'FacultyDegree',
                'FacultyProfessionalMembership',
                'FacultyTrainingSeminar',
                'FacultyAssignSubject'
            ])->where(['id' => $id])->first();
            $academic_degrees = $faculty->FacultyDegree;

            $professional_memberships = $faculty->FacultyProfessionalMembership;

            $training_seminars = $faculty->FacultyTrainingSeminar;

            $_faculty = $this->facultyRepository->_find($id);

            return view('faculty-info.index')->with([
                'faculty'                  => $faculty,
                'departments'              => $departments,
                'degrees'                  => $degrees,
                'academic_degrees'         => $academic_degrees,
                'professional_memberships' => $professional_memberships,
                'training_seminars'        => $training_seminars,
                'courses_taught'           => $_faculty->getCoursesTaught(),
                'assign_subjects'          => $faculty->FacultyAssignSubject,
                'publication_research'     => $faculty->FacultyResearchPublication
            ]);
        }


        public function destroy($id)
        {
            $type = request()->input('type');

            if ($type == 'academic_degree') {
                FacultyDegree::destroy($id);
            } else if ($type == 'professional_membership') {
                FacultyProfessionalMembership::destroy($id);
            } else if ($type == 'training_seminar') {
                FacultyTrainingSeminar::destroy($id);
            }


            Session::flash('alert-danger', 'Data has been deleted successfully.');

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Deleted faculty academic info data.'
            ]));


            return response()->json([
                'success' => true
            ]);


        }


        public function print()
        {
            $faculty = Faculty::find(request()->input('faculty-id'));
            return view('faculty-info.print')->with([
                'faculty'                  => $faculty,
                'academic_completions'     => $faculty->FacultyDegree,
                'professional_memberships' => $faculty->FacultyProfessionalMembership,
                'training_seminars'        => $faculty->FacultyTrainingSeminar
            ]);
        }
    }
