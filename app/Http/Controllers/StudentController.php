<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Http\Requests\StudentRequest;
    use App\Models\AcademicDegree;
    use App\Models\Student as StudentViewModel;
    use App\Repositories\StudentEloquentRepository;
    use App\Services\SemesterService;
    use Domain\Repository\IStudentRepository;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;
    use Illuminate\View\View;


    class StudentController extends Controller
    {

        protected IStudentRepository $studentRepository;
        protected StudentEloquentRepository $studentEloquentRepository;

        protected SemesterService $semesterService;


        public function __construct(IStudentRepository $studentRepository, StudentEloquentRepository $studentEloquentRepository, SemesterService $semesterService)
        {
            $this->studentRepository         = $studentRepository;
            $this->studentEloquentRepository = $studentEloquentRepository;
            $this->semesterService           = $semesterService;
        }


        public function show($id): View
        {
            $student = StudentViewModel::with(['Course', 'SemesterAdmission'])->where('id', $id)->first();
            $courses = AcademicDegree::all()->mapWithKeys(function ($i) {
                return [$i->id => $i->getDegree()];
            });

            return view('student.edit')->with([
                'courses'        =>  $courses,
                'academic_years' => academic_years(),
                'semesters'      => semesters(),
                'student'        => $student,
            ]);
        }

        public function update(StudentRequest $req, $id): RedirectResponse
        {


         $this->studentEloquentRepository->update($req, $id);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Update student information.'
            ]));


            return redirect('student')->with('alert-info', 'Record has been updated successfully');

        }

        public function index(): View
        {
            $user = Auth::user();

            if (request()->input('school_year')) {
                $year     = explode('-', request()->input('school_year'));
                $students = $this->studentRepository->filterBySchoolYear($year[0], $year[1]);

            } else {
                $students = StudentViewModel::with(['Course', 'SemesterAdmission'])->paginate(5);
            }

            $school_years = collect($this->semesterService->getSchoolYears())->mapWithKeys(function ($i) {
                return [$i => $i];
            });


            return view('student.index')->with([
                'students'     => $students,
                'school_years' => $school_years
            ]);
        }

        public function create(): View
        {

            $courses = AcademicDegree::all()->mapWithKeys(function ($i) {
                return [$i->id => $i->getDegree()];
            });

            return view('student.create')->with([
                'courses'        => $courses,
                'academic_years' => academic_years(),
                'semesters'      => semesters()
            ]);
        }

        public function store(StudentRequest $req): RedirectResponse
        {
            $this->studentEloquentRepository->save($req);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Add new student data.'
            ]));


            return redirect('student')->with('alert-success', 'New record has been created successfully.');
        }

        public function destroy($id): JsonResponse
        {

            $this->studentRepository->Delete($id);

            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Delete student data.'
            ]));


            return response()->json([
                'success' => true
            ]);
        }

        public function print()
        {
            $student_id = request()->input('student-id');

            $student = \App\Models\Student::find($student_id);

            return view('student.print')->with([
                'student' => $student
            ]);
        }

    }
