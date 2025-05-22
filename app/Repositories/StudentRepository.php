<?php

    namespace App\Repositories;

    use App\Models\SemesterAdmission;
    use App\Models\Student as StudentViewModel;
    use App\Models\StudentInfo as StudentInfoDB;
    use App\Models\User as UserDB;
    use Domain\Entities\Student;
    use App\Models\Student as StudentDB;

    use Domain\Repository\IStudentRepository;
    use Illuminate\Contracts\Pagination\LengthAwarePaginator;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Hash;


    class StudentRepository implements IStudentRepository
    {


        public function Save(Student $student, string $course_id): void
        {

            $student->getSemesterAdmission()->getAcademicYearStart();

            $user = UserDB::create([
                'username' => $student->getStudentId(),
                'password' => Hash::make($student->getStudentId()),
                'role'     => 'student',
            ]);
            $s    = StudentDB::create([
                'user_id'        => $user->id,
                'course_id'      => $course_id,
                'student_number' => $student->getStudentId(),
                'firstname'      => $student->getFirstname(),
                'middlename'     => $student->getLastname(),
                'lastname'       => $student->getLastname(),
                'gender'         => $student->getGender(),
                'birthdate'      => $student->getBirthdate(),
                'contact_number' => $student->getContactNumber(),

            ]);

            $info = $student->getStudentInfo();

            StudentInfoDB::create([
                'student_id'        => $s->id,
                'religion'          => $info->getReligion(),
                'home_address'      => $info->getHomeAddress(),
                'fathers_name'      => $info->getFathersName(),
                'mothers_name'      => $info->getMothersName(),
                'mother_occupation' => $info->getMotherOccupation(),
                'father_occupation' => $info->getFatherOccupation(),
            ]);

            $admission = $student->getSemesterAdmission();

            SemesterAdmission::create([
                'student_id'          => $s->id,
                'academic_year_start' => $admission->getAcademicYearStart(),
                'academic_year_end'   => $admission->getAcademicYearEnd(),
                'semester'            => $admission->getSemester(),
            ]);


        }

        public function Update(Student $student, string $course_id): void
        {
            $id = $student->getId();

            $student->getSemesterAdmission()->getAcademicYearStart();


            $s = StudentDB::where(['id' => $id])->update([
                'course_id'      => $course_id,
                'student_number' => $student->getStudentId(),
                'firstname'      => $student->getFirstname(),
                'middlename'     => $student->getLastname(),
                'lastname'       => $student->getLastname(),
                'gender'         => $student->getGender(),
                'birthdate'      => $student->getBirthdate(),
                'contact_number' => $student->getContactNumber(),
                'email_address' => $student->getEmailAddress(),
                'civil_status' => $student->getCivilStatus()
            ]);

            $info = $student->getStudentInfo();

            StudentInfoDB::where(['student_id' => $id])->update([
                'religion'          => $info->getReligion(),
                'home_address'      => $info->getHomeAddress(),
                'fathers_name'      => $info->getFathersName(),
                'mothers_name'      => $info->getMothersName(),
                'mother_occupation' => $info->getMotherOccupation(),
                'father_occupation' => $info->getFatherOccupation(),
            ]);

            $admission = $student->getSemesterAdmission();


//            $exists = DB::table('semester_admissions')->where([
//                'student_id' => $id
//            ])->exists();
//
//            if ($exists) {
                DB::table('semester_admissions')->where([
                    'student_id' => $id
                ])->delete();

                SemesterAdmission::create([
                    'student_id'          => $id,
                    'academic_year_start' => $admission->getAcademicYearStart(),
                    'academic_year_end'   => $admission->getAcademicYearEnd(),
                    'semester'            => $admission->getSemester(),
                ]);
//            }


        }

        public function Delete(string $id)
        {
            StudentViewModel::destroy($id);
        }

        public function all(): Collection
        {
            return StudentDB::all();
        }


        public function filterBySchoolYear(int $from, int $to): LengthAwarePaginator
        {
            $sql = "SELECT sa.student_id FROM semester_admissions sa ";
            $sql .= "left join students s on s.id = sa.student_id ";
            $sql .= "WHERE sa.academic_year_start = ".$from." AND sa.academic_year_end = ".$to."" ;

            $student_ids =  collect(DB::select(DB::raw($sql)))->map(function ($i){
                return $i->student_id;
            }) ;

            return StudentDB::whereIn('id', $student_ids )->paginate(5);



        }
    }
