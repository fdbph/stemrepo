<?php

    namespace Domain\Entities;

    class SemesterAdmission
    {
        protected string $academic_year;
        protected string $semester;


        public function __construct(string $academic_year, string $semester)
        {
            $this->academic_year = $academic_year;
            $this->semester      = $semester;
        }

        public function getAcademicYear(): string
        {
            return $this->academic_year;
        }

        public function getSemester(): string
        {
            return $this->semester;
        }

        public function getAcademicYearStart(): int
        {
            $acad_year = explode('-', $this->academic_year);
            return $acad_year[0];
        }

        public function getAcademicYearEnd(): int
        {
            $acad_year = explode('-', $this->academic_year);
            return $acad_year[1];
        }


    }
