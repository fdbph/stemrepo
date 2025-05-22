<?php

    namespace App\Repositories;

    use App\Models\AcademicDegree;
    use App\Models\Faculty as FacultyDBModel;
    use App\Models\User;
    use Domain\Aggregate\Faculty\Entity\CoursesTaught;
    use Domain\Aggregate\Faculty\Entity\Faculty;
    use Domain\Aggregate\Faculty\Entity\PublicationResearch;
    use Domain\Aggregate\Faculty\Entity\ResearchPresentation;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Aggregate\Faculty\ValueObject\ResearchFile;
    use Domain\Shared\Entity\ICourse;
    use Domain\Shared\ValueObject\EmployeeInfo;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Hash;

    class FacultyRepository extends Repository implements IFacultyRepository
    {

        public function __construct(FacultyDBModel $model)
        {
            parent::__construct($model);
        }

        public function all(): Collection
        {
            return FacultyDBModel::all();
        }

        public function _all(): array
        {
            $d = DB::table('faculties')->get();
            return $d->map(function ($i) {
                return new Faculty(new EmployeeInfo($i->id_number, $i->firstname, $i->lastname), $i->id);
            })->toArray();
        }


        public function getAllAcademicDegrees(): Collection
        {
            return AcademicDegree::all();
        }

        public function Save(Faculty $faculty, string $department_id, string $degree): void
        {
            $id_number = $faculty->employeeInfo()->getIdNumber();

            $user = User::create([
                'username' => $id_number,
                'password' => Hash::make($id_number)
            ]);
            $fac  = FacultyDBModel::create([
                'user_id'       => $user->id,
                'department_id' => $department_id,
                'id_number'     => $id_number,
                'firstname'     => $faculty->employeeInfo()->getFirstname(),
                'lastname'      => $faculty->employeeInfo()->getLastname(),
            ]);
            $this->SaveDegree($fac->id, $degree);


        }

        public function Find(string $id): Model
        {
            return FacultyDBModel::with([
                'FacultyDegree',
                'FacultyAssignCourse',
                'Department',
                'FacultyProfessionalMembership',
                'FacultyTrainingSeminar',
                'FacultyResearchPublication.FacultyResearchPublicationInfo'
            ])->where(['id' => $id])->first();
        }

        public function _find(string $id): ?Faculty
        {
            $f   = $this->Find($id);
            $pub = $f?->FacultyResearchPublication;


            if (!$f) return null;
            $faculty = new Faculty(
                new EmployeeInfo($f->id_number, $f->firstname, $f->lastname),
                $f->id
            );

            $f->FacultyAssignCourse->map(function ($i) use ($faculty) {
                $ac = $i->AcademicDegree;
                $faculty->setCoursesTaught(new CoursesTaught($ac->abbrevs, $ac->program, $i->id));
            });

            foreach ($f->FacultyResearchPublication as $pub) {
                $pres     = $pub?->FacultyResearchPresentation;
                $pub_info = $pub?->FacultyResearchPublicationInfo;

                $faculty->setPublicationResearch(new PublicationResearch(
                    $pub?->title ?? "",
                    $pub?->id ?? null,
                ));

                foreach ($faculty->getPublicationResearch() as $research) {
                    $research->setUploadedFile(
                        new ResearchFile($pub?->research_file ?? "N/A", 'pdf')
                    );
                    $research->setInfo($pub_info->date ?? "", $pub_info->journal ?? "N/A");
                    $research->setPresentation(new ResearchPresentation(
                        $pres?->date, $pres?->venue, $pres?->conference_name
                    ));
                }

            }


            return $faculty;
        }


        private function SaveDegree(string $faculty_id, string $degree_id): void
        {

            DB::table('faculty_degrees')->where([
                'faculty_id' => $faculty_id,
            ])->delete();

            DB::table('faculty_degrees')->insert([
                'id'                 => uuid(),
                'faculty_id'         => $faculty_id,
                'academic_degree_id' => $degree_id,
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);
        }

        public function Update(Faculty $faculty, string $department_id, string $degree): void
        {
            $id = $faculty->getId();

            FacultyDBModel::where(['id' => $id])->update([
                'department_id' => $department_id,
                'id_number'     => $faculty->employeeInfo()->getIdNumber(),
                'firstname'     => $faculty->employeeInfo()->getFirstname(),
                'lastname'      => $faculty->employeeInfo()->getLastname(),
            ]);

            $this->SaveDegree($id, $degree);
        }


        public function Delete(string $id): void
        {
            FacultyDBModel::destroy($id);
        }

        public function CountAllListOfAcadDegrees(): array
        {
            $sql = "SELECT ad.abbrevs, COUNT(ad.abbrevs) as count_acad FROM faculty_degrees fd ";
            $sql .= "left outer join academic_degrees ad on ad.id = fd.academic_degree_id ";
            $sql .= "GROUP BY ad.abbrevs ";
            $sql .= "ORDER BY ad.abbrevs ASC";
            return DB::select(DB::raw($sql));
        }

        public function CountByDegrees(string $degree_id): int
        {
            return DB::table('faculty_degrees')->where(['academic_degree_id' => $degree_id])->count();
        }

        public function search(string $text, string $column): Collection
        {

            $sql    = "SELECT f.id as id, CONCAT(f.firstname, ' ', f.lastname) as c_name, ";
            $sql    .= "f.id_number as id_number, ";
            $sql    .= "ad.program as acad_degree, ";
            $sql    .= "c.code as course_code ";
            $sql    .= "FROM faculties f ";
            $sql    .= "LEFT JOIN courses c ON f.department_id = c.id ";
            $sql    .= "LEFT JOIN faculty_degrees fd on f.id = fd.faculty_id ";
            $sql    .= "LEFT JOIN academic_degrees ad on fd.academic_degree_id = ad.id ";
            $sql    .= "HAVING " . $column . " LIKE '%" . $text . "%';";
            $result = DB::select(DB::raw($sql));

            $ids = collect($result)->map(function ($item) {
                return $item->id;
            })->toArray();

            return FacultyDBModel::whereIn('id', $ids)->get();


        }


        public function saveAssignCourse(Faculty $faculty): void
        {
            $this->delete_table('faculty_assign_courses');

            foreach ($faculty->getCoursesTaught() as $course) {
                /** @var $course  ICourse */
                DB::table('faculty_assign_courses')->insert([
                    'id'                 => uuid(),
                    'faculty_id'         => $faculty->getId(),
                    'academic_degree_id' => $course->getId(),
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
            }

        }

        public function removeAssignCourse(string $id): void
        {
            DB::table('faculty_assign_courses')->where([
                'id' => $id
            ])->delete();
        }


        public function saveResearchInfo(Faculty $faculty): void
        {
            $research = $faculty->getPublicationResearch();
        }

        public function saveResearchTitleWithFile(Faculty $faculty): void
        {
            $research = $faculty->getPublicationResearch();
        }

        public function saveResearchPresentation(Faculty $faculty): void
        {
            $research     = $faculty->getPublicationResearch();
        }

        public function findByResearch(string $id): ?PublicationResearch
        {
            $data = DB::table('faculty_research_publications')->where(['id' => $id])->first();
            if (!$data) return null;

            $publication = new PublicationResearch($data->title, $data->id);
            $publication->setUploadedFile(
                new ResearchFile($pub?->research_file ?? "N/A", 'pdf')
            );
            $this->setPublicationInfo($publication, $data->id);
            $this->setPresentation($publication, $data->id);

            return $publication;


        }

        private function setPublicationInfo(PublicationResearch $publication, string $id): void
        {
            $pub_info = DB::table('faculty_research_publication_infos')
                ->where(['faculty_research_publication_id' => $id])->first();

            $publication->setInfo($pub_info->date ?? "", $pub_info->journal ?? "N/A");
        }

        private function setPresentation(PublicationResearch $publication, string $id): void
        {
            $pres = DB::table('faculty_research_presentations')
                ->where(['faculty_research_publication_id' => $id])->first();

            $publication->setPresentation(new ResearchPresentation(
                $pres?->date, $pres?->venue, $pres?->conference_name
            ));

        }


        public function saveResearchTitle(string $title, string $research_id): void
        {
            // TODO: Implement saveResearchTitle() method.
        }

        public function updateResearchTitle(PublicationResearch $research, string $id): void
        {
            DB::table("faculty_research_presentations")->where([
                'id' => $id
            ])->update([
                'title' => $research->getResearchTitle()
            ]);
        }
    }

