<?php

    namespace Domain\Aggregate\AcademicDepartment\Entity;

    use Domain\Entities\Entity;

    class Subject extends Entity
    {
        protected string $code;
        protected string $description;
        protected CourseOffered $course;

        public function __construct(CourseOffered $course, string $code, string $description, ?string $id = null)
        {
            $this->code        = $code ;
            $this->description = $description;
            $this->course      = $course;
            parent::__construct($id);
        }

        public function getCode(): string
        {
            return $this->code;
        }

        public function getDescription(): string
        {
            return $this->description;
        }

        public function getCourse(): CourseOffered
        {
            return $this->course;
        }

        public function setCode(string $code): void
        {
            $this->code = $code;
        }

        public function setDescription(string $description): void
        {
            $this->description = $description;
        }




    }
