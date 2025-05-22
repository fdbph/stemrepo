<?php

    namespace Domain\Aggregate\AcademicDepartment\Entity;

    use Domain\Entities\Entity;


    class AcademicDepartment extends Entity
    {


        protected string $department; //computer studies, criminal justice
        protected CourseOffered $courseOffered;
        protected Subject $subject;


        public function __construct(string|null $department, ?string $id = null)
        {
            $this->department = $department ?? "N/A";

            parent::__construct($id);
        }

        public function getDepartment(): string
        {
            return $this->department;
        }

        public function setCourseOffered(CourseOffered $courseOffered): void
        {
            $this->courseOffered = $courseOffered;
        }

        public function getCourseOffered(): CourseOffered
        {
            return $this->courseOffered;
        }

        public function addNewSubject(Subject $subject): void
        {
            $this->subject = $subject;
        }

        public function getSubject(): Subject
        {
            return $this->subject;
        }


    }
