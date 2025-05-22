<?php

    namespace Domain\Entities;

    class StudentInfo
    {
        protected string $religion;
        protected string $home_address;
        protected string $fathers_name;
        protected string $mothers_name;
        protected string $mother_occupation;
        protected string $father_occupation;

        /**
         * @param string $religion
         * @param string $home_address
         * @param string $fathers_name
         * @param string $mothers_name
         * @param string $mother_occupation
         * @param string $father_occupation
         */
        public function __construct(string $religion, string $home_address, string $fathers_name, string $mothers_name, string $mother_occupation, string $father_occupation)
        {
            $this->religion          = $religion;
            $this->home_address      = $home_address;
            $this->fathers_name      = $fathers_name;
            $this->mothers_name      = $mothers_name;
            $this->mother_occupation = $mother_occupation;
            $this->father_occupation = $father_occupation;
        }

        public function getReligion(): string
        {
            return $this->religion;
        }

        public function getHomeAddress(): string
        {
            return $this->home_address;
        }

        public function getFathersName(): string
        {
            return $this->fathers_name;
        }

        public function getMothersName(): string
        {
            return $this->mothers_name;
        }

        public function getMotherOccupation(): string
        {
            return $this->mother_occupation;
        }

        public function getFatherOccupation(): string
        {
            return $this->father_occupation;
        }





    }
