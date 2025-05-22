<?php

	namespace Domain\Repository;

	use Domain\Entities\Student;
    use Illuminate\Contracts\Pagination\LengthAwarePaginator;
    use Illuminate\Database\Eloquent\Collection;

    interface IStudentRepository
	{
        public function Save(Student $student, string $course_id) : void;

        public function Update(Student $student, string $course_id): void;

        public function Delete(string $id);

        public function all() : Collection;

        public function filterBySchoolYear(int $from, int $to) : LengthAwarePaginator;
	}
