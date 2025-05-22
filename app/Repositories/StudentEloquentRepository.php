<?php

    namespace App\Repositories;

    use App\Models\Student;
    use App\Models\User;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;

    class StudentEloquentRepository extends Repository
    {

        public function __construct(Student $model)
        {
            $this->model = $model;
            parent::__construct($model);
        }

        public function save(Request $req)
        {
            $student_id = $req->input('student_id');
            $year       = $req->input('academic_year');

            $user = User::create([
                'username' => $student_id,
                'password' => Hash::make($student_id),
                'role'     => 'student',
            ]);

            $student = $this->model->create([
                'user_id'            => $user->id,
                'image'              => null,
                'student_number'     => $student_id,
                'civil_status'       => $req->input('civil_status'),
                'email_address'      => $req->input('email_address'),
                'firstname'          => $req->input('firstname'),
                'middlename'         => $req->input('middlename'),
                'lastname'           => $req->input('lastname'),
                'suffix'             => $req->input('suffix'),
                'gender'             => $req->input('gender'),
                'birthdate'          => $req->input('birthdate'),
                'contact_number'     => $req->input('contact_number'),
                'academic_degree_id' => $req->input('course'),
            ]);
            $student->StudentInfo()->create([
                'religion'          => $req->input('religion'),
                'home_address'      => $req->input('address'),
                'fathers_name'      => $req->input('fathers_name'),
                'mothers_name'      => $req->input('mothers_name'),
                'mother_occupation' => $req->input('mother_occupation'),
                'father_occupation' => $req->input('father_occupation'),
            ]);

            $student->SemesterAdmission()->create([
                'academic_year_start' => getAcademicYearStart($year),
                'academic_year_end'   => getAcademicYearEnd($year),
                'semester'            => $req->input('semester')
            ]);
        }

        public function update(Request $req, $id)
        {
            $student_id = $req->input('student_id');
            $year       = $req->input('academic_year');

            $student = $this->model->where(['id' => $id])->update([
                'image'              => null,
                'student_number'     => $student_id,
                'civil_status'       => $req->input('civil_status'),
                'email_address'      => $req->input('email_address'),
                'firstname'          => $req->input('firstname'),
                'middlename'         => $req->input('middlename'),
                'lastname'           => $req->input('lastname'),
                'suffix'             => $req->input('suffix'),
                'gender'             => $req->input('gender'),
                'birthdate'          => $req->input('birthdate'),
                'contact_number'     => $req->input('contact_number'),
                'academic_degree_id' => $req->input('course'),
            ]);
            $student = $this->model->find($id);
            $student->StudentInfo()->update([
                'religion'          => $req->input('religion'),
                'home_address'      => $req->input('address'),
                'fathers_name'      => $req->input('fathers_name'),
                'mothers_name'      => $req->input('mothers_name'),
                'mother_occupation' => $req->input('mother_occupation'),
                'father_occupation' => $req->input('father_occupation'),
            ]);

            $student->SemesterAdmission()->update([
                'academic_year_start' => getAcademicYearStart($year),
                'academic_year_end'   => getAcademicYearEnd($year),
                'semester'            => $req->input('semester')
            ]);
        }

    }
