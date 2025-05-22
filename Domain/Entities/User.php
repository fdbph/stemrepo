<?php

    namespace Domain\Entities;

    use Illuminate\Support\Facades\Hash;

    class User extends Entity
    {
        protected string $username;
        protected string $password;
        protected string $role;
        protected Student $student;


        public function __construct(string $username, string $password, string $role, ?string $id = null)
        {
            $this->username = $username;
            $this->password = $password;
            $this->role     = $role;
            parent::__construct($id);
        }

        public function setStudentInfo(string $firstname, string $lastname): void
        {
            $id            = "111-" . time();
            $this->student = new Student(
                $id, $firstname, '', $lastname, 'male', now(), ''
            );
        }

        public function getUsername(): string
        {
            return $this->username;
        }

        public function getPassword(): string
        {
            return $this->password;
        }

        public function getHashPassword() : string
        {
            return Hash::make($this->password);
        }

        public function getRole(): string
        {
            return $this->role;
        }

        public function getStudent(): Student
        {
            return $this->student;
        }





    }
