<?php

	namespace Domain\Repository;

	use Illuminate\Database\Eloquent\Collection;

    interface ISemesterRepository
	{
        public function GetAllSemesterYears() : Collection;

        public function CountAllTermSemester(string $semester, int $start, int $end) : int;




	}
