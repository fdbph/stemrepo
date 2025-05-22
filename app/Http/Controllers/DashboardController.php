<?php

    namespace App\Http\Controllers;

    use App\Models\AcademicDegree;
    use App\Services\CountRecordService;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Repository\IArchiveRepository;
    use Domain\Repository\ISemesterRepository;

    class DashboardController extends Controller
    {

        protected CountRecordService $countRecordService;
        protected IArchiveRepository $archiveRepository;
        protected IFacultyRepository $facultyRepository;
        protected ISemesterRepository $semesterRepository;


        public function __construct(CountRecordService $countRecordService, IArchiveRepository $archiveRepository, IFacultyRepository $facultyRepository, ISemesterRepository $semesterRepository)
        {
            $this->countRecordService = $countRecordService;
            $this->archiveRepository  = $archiveRepository;
            $this->facultyRepository  = $facultyRepository;
            $this->semesterRepository = $semesterRepository;
        }


        public function index()
        {
            $owners = $this->archiveRepository->GetAllArchiveOwners();

            $countUser        = $this->countRecordService->totalUsers();
            $count_students   = $this->countRecordService->totalStudents();
            $count_department = $this->countRecordService->totalDepartments();
            $count_archives   = $this->countRecordService->totalArchives();


            $acad_degrees = AcademicDegree::all()->mapWithKeys(function ($d) {
                return [$d->id => $d->abbrevs];
            })->toArray();


            $acad_count = $this->countFacultyAcademicDegree($acad_degrees);


            $doc_types  = $this->GetAllDocumentTypes();
            $doc_counts = $this->GetAllDocumentTypeCount($doc_types);

            $uploaded_per_month_date  = $this->GetAllDateUploadedDocPerMonth();
            $uploaded_per_month_count = $this->CountAllUploadedDocPerMonth($uploaded_per_month_date);

            $semesters = $this->semesterRepository->GetAllSemesterYears();


            $school_years    = [];
            $firstSemester   = [];
            $secondSemesters = [];

            $semesters = $this->semesterRepository->GetAllSemesterYears();

            foreach ($semesters as $sem) {
                $school_years[] = $sem->getYearTerm();

                if ($sem->semester == '1st') {
                    $firstSemester[] = $this->semesterRepository->CountAllTermSemester(
                        '1st', $sem->academic_year_start, $sem->academic_year_end
                    );
                } else {
                    $secondSemesters[] = $this->semesterRepository->CountAllTermSemester(
                        '2nd', $sem->academic_year_start, $sem->academic_year_end
                    );
                }
            }


            return view('dashboard.index')->with([
                'uploaded_per_month_date'  => array_keys($uploaded_per_month_date),
                'uploaded_per_month_count' => $uploaded_per_month_count,
                'upload_doc_types'         => array_values($doc_types),
                'upload_doc_counts'        => $doc_counts,
                'acad_degrees'             => array_values($acad_degrees),
                'acad_count'               => $acad_count,
                'count_user'               => $countUser,
                'count_students'           => $count_students,
                'count_department'         => $count_department,
                'count_archives'           => $count_archives,
                'owners'                   => $owners,
                'school_terms'             => $school_years,
                'count1stSemesters' => $firstSemester,
                'count2ndSemesters' => $secondSemesters,
            ]);
        }


        private function CountAllUploadedDocPerMonth($dates): array
        {
            $result = [];

            foreach ($dates as $date => $count) {
                $result[] = count($count);
            }
            return $result;


        }

        private function GetAllDateUploadedDocPerMonth(): array
        {
            $result       = [];
            $groupByDates = $this->archiveRepository->GetAllGroupByDate();

            foreach ($groupByDates as $date => $groupByDate) {
                $result[$date] = $groupByDate;
            }


            return $result;

        }

        private function GetAllDocumentTypes(): array
        {
            $result = $this->archiveRepository->all();

            return collect($result)->mapWithKeys(function ($d) {
                return [$d->type => getDocumentType($d->type)];
            })->unique()->toArray();

        }


        private function GetAllDocumentTypeCount($doc_types): array
        {

            $count = [];
            foreach ($doc_types as $type => $value) {
                $r_count = $this->archiveRepository->CountDocumentByType($type);
                $count[] = $r_count;
            }
            return $count;

        }


        private function countFacultyAcademicDegree(array $acad_degrees): array
        {
            $acad_count = [];

            foreach ($acad_degrees as $id => $degree) {

                $count        = $this->facultyRepository->CountByDegrees($id);
                $acad_count[] = $count;
            }

            return $acad_count;

        }


    }
