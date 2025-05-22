<?php

    namespace Domain\Entities;

    use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;

    class Student extends Entity
    {
        protected string $student_id;
        protected string $firstname;
        protected string $middlename;
        protected string $lastname;
        protected string $gender;
        protected string $birthdate;
        protected string $contact_number;
        protected string $email_address;
        protected string $civil_status;

        protected StudentInfo $studentInfo;

        protected SemesterAdmission $semesterAdmission;


        public function __construct(
            string $student_id, string $firstname, string $middlename, string $lastname, string $gender,
            string $birthdate, string $contact_number, string $email_address, string $civil_status, ?string $id = null)
        {
            $this->student_id     = $student_id;
            $this->firstname      = $firstname;
            $this->middlename     = $middlename;
            $this->lastname       = $lastname;
            $this->gender         = $gender;
            $this->birthdate      = $birthdate;
            $this->contact_number = $contact_number;
            $this->email_address  = $email_address;
            $this->civil_status   = $civil_status;
            parent::__construct($id);
        }


        public function getFirstname(): string
        {
            return $this->firstname;
        }

        public function getMiddlename(): string
        {
            return $this->middlename;
        }

        public function getLastname(): string
        {
            return $this->lastname;
        }

        public function getStudentInfo(): StudentInfo
        {
            return $this->studentInfo;
        }

        public function getStudentId(): string
        {
            return $this->student_id;
        }

        public function getGender(): string
        {
            return $this->gender;
        }

        public function getBirthdate(): string
        {
            return $this->birthdate;
        }

        public function getContactNumber(): string
        {
            return $this->contact_number;
        }

        public function setStudentInfo($religion,
                                       $home_address,
                                       $fathers_name,
                                       $mothers_name,
                                       $mother_occupation,
                                       $father_occupation): void
        {

            $this->studentInfo = new StudentInfo($religion,
                $home_address,
                $fathers_name,
                $mothers_name,
                $mother_occupation,
                $father_occupation);

        }

        public function setSemesterAdmission(SemesterAdmission $admission): void
        {

            $this->semesterAdmission = $admission;

        }

        public function getSemesterAdmission(): SemesterAdmission
        {
            return $this->semesterAdmission;
        }

        public function getEmailAddress(): string
        {
            return $this->email_address;
        }

        public function getCivilStatus(): string
        {
            return $this->civil_status;
        }


    }
