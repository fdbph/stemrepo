<?php

    namespace App\Repositories;


    use App\Models\AcademicDegree as AcademicDegreeTable;
    use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;
    use Domain\Aggregate\AcademicDepartment\Entity\CourseOffered;
    use Domain\Aggregate\AcademicDepartment\Entity\Subject;
    use Domain\Aggregate\AcademicDepartment\Repository\IAcademicDepartmentRepository;
    use Domain\Aggregate\AcademicDepartment\ValueObject\Prospectus;
    use Domain\Aggregate\Faculty\Entity\Faculty;
    use Domain\Shared\ValueObject\EmployeeInfo;
    use Illuminate\Contracts\Pagination\Paginator;
    use Illuminate\Support\Collection;
    use Illuminate\Support\Facades\DB;
    use App\Models\Subject as SubjectTable;


    class AcademicDepartmentRepository implements IAcademicDepartmentRepository
    {

        public function save(AcademicDepartment $academicProgram): void
        {
            DB::transaction(function () use ($academicProgram) {

                $course = $academicProgram->getCourseOffered();


                DB::table('academic_degrees')->insert([
                    'id'                     => uuid(),
                    'date_of_offering'       => $course->getDateOfOffering(),
                    'field_of_study_id'      => $academicProgram->getId(),
                    'degree'                 => $course->getDegreeType(),
                    'abbrevs'                => $course->getAbbrev(),
                    'program'                => $course->getDescription(),
                    'program_chair'          => $course->hasProgramChair() ? $course->getProgramChair()->getId() : null,
                    'curriculum_file'        => $course->getProspectusFilename(),
                    'level_of_accreditation' => $course->getLevelOfAccreditation(),
                    'created_at'             => now(),
                    'updated_at'             => now()
                ]);


            });
        }

        public function update(AcademicDepartment $academicProgram)
        {
            $course = $academicProgram->getCourseOffered();

            DB::transaction(function () use ($academicProgram, $course) {


                $hasFile = $course->hasProspectus();

                DB::table('academic_degrees')->where([
                    'id' => $course->getId(),
                ])->update([
                    'date_of_offering'       => $course->getDateOfOffering(),
                    'field_of_study_id'      => $academicProgram->getId(),
                    'degree'                 => $course->getDegreeType(),
                    'abbrevs'                => $course->getAbbrev(),
                    'program'                => $course->getDescription(),
                    'level_of_accreditation' => $course->getLevelOfAccreditation(),
                    'program_chair'          => $course->hasProgramChair() ? $course->getProgramChair()->getId() : null
                ]);

                if ($course->hasProspectus()) {
                    DB::table('academic_degrees')->where([
                        'id' => $course->getId(),
                    ])->update([
                        'curriculum_file' => $course->getProspectusFilename(),
                    ]);
                }


            });
        }

        public function getAllCoursesOfferedPaginate(int $page): Paginator
        {
            $academic_degrees = DB::table('academic_degrees')->paginate($page);

            dd($academic_degrees);
        }


        public function findByCourse(string $id): ?AcademicDepartment
        {
            $d = DB::table('academic_degrees')->where('id', $id)->first();

            $f       = DB::table('field_of_studies')->find($d->field_of_study_id);
            $faculty = DB::table('faculties')->find($d->program_chair);

            $academic_degree = new AcademicDepartment($f?->field, $f?->id);
            $course_offered  = new CourseOffered(
                $d->degree,
                $d->abbrevs,
                $d->program,
                $d->id,
            );

            $course_offered->setDateOfOffering($d->date_of_offering);
            $course_offered->setProgramChair(new Faculty(
                    new EmployeeInfo($faculty->id_number ?? "",
                        $faculty->firstname ?? "",
                        $faculty->lastname ?? ""
                    ),
                    $faculty->id ?? "")
            );
            $course_offered->setProspectus(new Prospectus($d->curriculum_file ?? "", 'pdf'));

            $course_offered->setLevelOfAccreditation($d->level_of_accreditation);
            $academic_degree->setCourseOffered($course_offered);


            return $academic_degree;
        }

        public function find(string $id): AcademicDepartment
        {
            $d = DB::table('field_of_studies')->find($id);
            return new AcademicDepartment($d->field, $d->id);
        }

        public function getAllPaginate(int $page): Paginator
        {
            $academic_degree_data = AcademicDegreeTable::with([
                'FieldOfStudy', 'ProgramChair'
            ])->paginate($page);

            $academic_degrees = $this->aggregates(collect($academic_degree_data->items()));

            $academic_degree_data->setCollection($academic_degrees);


            return $academic_degree_data;

        }

        public function getAllCoursesOffered(): Collection
        {

            $academic_degree_data = AcademicDegreeTable::with([
                'FieldOfStudy', 'ProgramChair'
            ])->get();

            return $this->aggregates($academic_degree_data);

        }

        private function aggregates(Collection $items): Collection
        {

            return collect($items)->map(function ($i) {
                $faculty         = $i->ProgramChair;
                $academic_degree = new AcademicDepartment($i->FieldOfStudy->field, $i->FieldOfStudy->id);
                $course_offered  = new CourseOffered(
                    $i->degree,
                    $i->abbrevs,
                    $i->program,
                    $i->id,
                );

                $course_offered->setDateOfOffering($i->date_of_offering);
                $course_offered->setProgramChair(new Faculty(
                        new EmployeeInfo(
                            $faculty->id_number ?? "",
                            $faculty->firstname ?? "",
                            $faculty->lastname ?? "",
                        ),
                        $faculty->id ?? "")
                );

                $course_offered->setProspectus(new Prospectus($i->curriculum_file ?? "", 'pdf'));
                $course_offered->setLevelOfAccreditation($i->level_of_accreditation);
                $academic_degree->setCourseOffered($course_offered);

                return $academic_degree;
            });

        }

        public function getAllSubjectsPaginate(int $page): Paginator
        {
            $subjects = SubjectTable::with(['AcademicDegree'])->paginate($page);

            $subjects->setCollection(collect($subjects->items())->map(function ($i) {
                $c = $i->AcademicDegree;
                return new Subject(new CourseOffered(
                    $c->degree, $c->abbrevs, $c->program, $c->id
                ), $i->code, $i->description, $i->id);
            }));


            return $subjects;
        }

        public function findSubject(string $id): ?Subject
        {
            $subject = SubjectTable::with(['AcademicDegree'])->find($id);
            $c       = $subject->AcademicDegree;

            return new Subject(new CourseOffered(
                $c->degree, $c->abbrevs, $c->program, $c->id
            ), $subject->code, $subject->description, $subject->id);

        }

        public function saveSubject(Subject $subject): void
        {
            DB::table('subjects')->insert([
                'id'                 => uuid(),
                'academic_degree_id' => $subject->getCourse()->getId(),
                'code'               => $subject->getCode(),
                'description'        => $subject->getDescription(),
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);
        }

        public function updateSubject(Subject $subject): void
        {
            DB::table('subjects')->where(['id' => $subject->getId()])->update([
                'academic_degree_id' => $subject->getCourse()->getId(),
                'code'               => $subject->getCode(),
                'description'        => $subject->getDescription(),
            ]);
        }

        public function getAllSubjectDropDown(): array
        {
            return SubjectTable::all()->mapWithKeys(function ($i) {
                return [$i->id => $i->code . " (" . $i->description . ")"];
            })->toArray();
        }
    }
