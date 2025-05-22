<?php

	namespace Domain\Aggregate\AcademicDepartment\Repository;

	use Domain\Aggregate\AcademicDepartment\Entity\AcademicDepartment;
    use Domain\Aggregate\AcademicDepartment\Entity\Subject;
    use Illuminate\Contracts\Pagination\Paginator;
    use Illuminate\Support\Collection;

    interface IAcademicDepartmentRepository
	{

        public function save(AcademicDepartment $academicProgram) : void;
        public function update(AcademicDepartment $academicProgram);

        public function getAllPaginate(int $page) : Paginator;

        public function find(string $id) : AcademicDepartment | null;

        public function findByCourse(string $id) : ?AcademicDepartment;

        public function getAllCoursesOfferedPaginate(int $page);

        public function getAllCoursesOffered() : Collection;

        public function getAllSubjectsPaginate(int $page) : Paginator;
        public function getAllSubjectDropDown() : array;


        public function findSubject(string $id) : ?Subject;

        public function saveSubject(Subject $subject) : void;

        public function updateSubject(Subject $subject) : void;







	}
