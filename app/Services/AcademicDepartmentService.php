<?php

    namespace App\Services;

    use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;
    use Domain\Aggregate\AcademicDepartment\Repository\IAcademicDepartmentRepository;
    use Illuminate\Support\Collection;

    class AcademicDepartmentService
    {

        protected IAcademicDepartmentRepository $academicDepartmentRepository;


        public function __construct(IAcademicDepartmentRepository $academicDepartmentRepository)
        {
            $this->academicDepartmentRepository = $academicDepartmentRepository;
        }

        public function getAcademicProgramsDropdowns(): Collection
        {
            $programs = $this->academicDepartmentRepository->getAllCoursesOffered();
            return collect($programs)->mapWithKeys(function ($acad_dept) {
                /** @var  $acad_dept AcademicDepartment */
                $course = $acad_dept->getCourseOffered();
                return [$course->getId() => $course->getDescription() . " (" . $course->getAbbrev() . ")"];
            });

        }


    }
