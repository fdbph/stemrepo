<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Http\Requests\AcademicDegreeCreateRequest;
    use App\Http\Requests\AcademicDegreeUpdateRequest;
    use App\Models\AcademicDegree;
    use App\Models\FieldOfStudy;
    use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;
    use Domain\Aggregate\AcademicDepartment\Entity\CourseOffered;
    use Domain\Aggregate\AcademicDepartment\Repository\IAcademicDepartmentRepository;
    use Domain\Aggregate\Faculty\Entity\Faculty;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;
    use Illuminate\View\View;

    class AcademicDegreeController extends Controller
    {

        protected IFacultyRepository $facultyRepository;
        protected IAcademicDepartmentRepository $academicDepartment;

        public function __construct(IFacultyRepository $facultyRepository, IAcademicDepartmentRepository $academicDepartment)
        {
            $this->facultyRepository  = $facultyRepository;
            $this->academicDepartment = $academicDepartment;
        }


        public function index()
        {
            $data = $this->academicDepartment->getAllPaginate(10);

            return view('academic-degree.index')->with([
                'academic_degrees' => $data->items(),
                'paginate'         => $data->links()
            ]);

        }

        public function create(): View
        {

            $field_of_studies = FieldOfStudy::all()->mapWithKeys(function ($i) {
                return [$i->id => $i->field];
            });

            $faculties = collect($this->facultyRepository->_all())->mapWithKeys(function ($f) {
                /** @var $f Faculty */
                return [$f->getId() => $f->employeeInfo()->completeName()];
            });

            $level_of_accreditations = CourseOffered::accreditationLevel();


            return view('academic-degree.create')->with([
                'field_of_studies'        => $field_of_studies,
                'faculties'               => $faculties,
                'level_of_accreditations' => $level_of_accreditations
            ]);
        }


        public function show($id)
        {

            $academic_degree = $this->academicDepartment->findByCourse($id);

            $faculties = collect($this->facultyRepository->_all())->mapWithKeys(function ($f) {
                /** @var $f Faculty */
                return [$f->getId() => $f->employeeInfo()->completeName()];
            });
            $field_of_studies = FieldOfStudy::all()->mapWithKeys(function ($i) {
                return [$i->id => $i->field];
            });


            $level_of_accreditations = CourseOffered::accreditationLevel();

            return view('academic-degree.edit')->with([
                'field_of_study_id'   => $academic_degree->getId(),
                'degree'           => $academic_degree->getCourseOffered(),
                'field_of_studies' => $field_of_studies,
                'level_of_accreditations' => $level_of_accreditations,
                'faculties'               => $faculties,
            ]);
        }

        private function getFaculty($req)
        {
            if (!$req->input('program_chair')) {
                return null;
            }
           return  $this->facultyRepository->_find($req->input('program_chair'));
        }

        public function store(AcademicDegreeCreateRequest $req): RedirectResponse
        {


            $faculty = $this->getFaculty($req);

            $academic_degree = $this->setAcademicDegreeData($req, $faculty);

            $this->academicDepartment->save($academic_degree);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Added New Academic Degree'
            ]));

            return redirect('/academic-degree')
                ->with('alert-success', 'Record has bee added successfully.');
        }

        public function update(AcademicDegreeUpdateRequest $req, $id)
        {


            $faculty = $this->getFaculty($req);



            $course =  $this->academicDepartment->findbyCourse($id);

            $field_of_study = FieldOfStudy::find($req->input('field_of_study'));


            $academic_department = new AcademicDepartment($field_of_study->field, $field_of_study->id);
            $course_offered = new CourseOffered(
                $req->input('degree'),
                $req->input('abbrevs'),
                $req->input('program'),
                $course->getCourseOffered()->getId()
            );

            $course_offered->setProgramChair($faculty);

            $course_offered->setDateOfOffering($req->input('date_of_offering'));

            $course_offered->setLevelOfAccreditation($req->input('level_of_accreditation'));
            $course_offered->uploadProspectus($req->file('prospectus'));

            $academic_department->setCourseOffered($course_offered);


            $this->academicDepartment->update($academic_department);



            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Update Academic Degree'
            ]));

            return redirect('/academic-degree')
                ->with('alert-info', 'Record has bee updated successfully.');
        }

        public function destroy($id): JsonResponse
        {
            AcademicDegree::destroy($id);

            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Delete Academic Degree Data.'
            ]));

            return response()->json([
                'success' => true
            ]);
        }

        /**
         * @param AcademicDegreeCreateRequest $req
         * @param Faculty|null $faculty
         * @return AcademicDepartment
         */
        private function setAcademicDegreeData( $req, ?Faculty $faculty): AcademicDepartment
        {

            $academic_department = $this->academicDepartment->find($req->input('field_of_study'));



            $course_offered = new CourseOffered(
                $req->input('degree'),
                $req->input('abbrevs'),
                $req->input('program'),
            );

            $course_offered->setDateOfOffering($req->input('date_of_offering'));
            $course_offered->setProgramChair($faculty);
            $course_offered->setLevelOfAccreditation($req->input('level_of_accreditation'));
            $academic_department->setCourseOffered($course_offered);
            $course_offered->uploadProspectus($req->file('prospectus'));

            return $academic_department;
        }

    }
