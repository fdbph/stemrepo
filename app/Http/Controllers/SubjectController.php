<?php

    namespace App\Http\Controllers;

    use App\Services\AcademicDepartmentService;
    use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;
    use Domain\Aggregate\AcademicDepartment\Entity\CourseOffered;
    use Domain\Aggregate\AcademicDepartment\Entity\Subject;
    use Domain\Aggregate\AcademicDepartment\Repository\IAcademicDepartmentRepository;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;
    use PHPUnit\Framework\Error;

    class SubjectController extends Controller
    {
        protected IAcademicDepartmentRepository $academicDepartmentRepository;
        protected AcademicDepartmentService $academicDepartmentService;


        public function __construct(IAcademicDepartmentRepository $academicDepartmentRepository, AcademicDepartmentService $academicDepartmentService)
        {
            $this->academicDepartmentRepository = $academicDepartmentRepository;
            $this->academicDepartmentService    = $academicDepartmentService;
        }


        public function index()
        {
            $subjects = $this->academicDepartmentRepository->getAllSubjectsPaginate(5);

            return view('subject.index')->with([
                'subjects' => $subjects->items(),
                'paginate' => $subjects->links()
            ]);
        }

        public function create(): View
        {
            $programs = $this->academicDepartmentService->getAcademicProgramsDropdowns();

            return view('subject.create')->with([
                'programs' => $programs
            ]);
        }



        public function show($id)
        {
            $programs = $this->academicDepartmentService->getAcademicProgramsDropdowns();

            $subject = $this->academicDepartmentRepository->findSubject($id);

            return view('subject.edit')->with([
                'subject'  => $subject,
                'programs' => $programs
            ]);
        }

        public function store(Request $req): RedirectResponse
        {

            try {
                $val = Validator::make($req->all(), [
                    'code'             => 'required',
                    'description'      => 'required',
                    'academic_program' => 'required'
                ]);

                if ($val->fails()) {
                    return back()->withErrors($val)->withInput();
                }

                $code        = $req->input('code');
                $description = $req->input('description');

                $dept = $this->academicDepartmentRepository->findByCourse($req->input('academic_program'));
                $dept->addNewSubject(new Subject($dept->getCourseOffered(), $code, $description));

                $this->academicDepartmentRepository->saveSubject($dept->getSubject());

                return Redirect::to('/subject')->with('alert-success', "New subject has been added!");


            } catch (Error $e) {
                return Redirect::to('/subject')->with('alert-danger', $e->getMessage());
            }

        }

        public function  update(Request $req, $id)
        {
            $val = Validator::make($req->all(), [
                'code'             => 'required',
                'description'      => 'required',
                'academic_program' => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $acad = $this->academicDepartmentRepository->findByCourse($req->input('academic_program'));
            $course = $acad->getCourseOffered();

            $acad->setCourseOffered(new CourseOffered(
                $course->getDegreeType(),
                $course->getAbbrev(),
                $course->getDescription(),
                $req->input('academic_program')
            ));

            $subject = new Subject($acad->getCourseOffered(), $req->input('code'), $req->input('description'), $id);
            $this->academicDepartmentRepository->updateSubject($subject);

            return Redirect::to('/subject')->with('alert-info', "Subject has been updated!");
        }
    }
