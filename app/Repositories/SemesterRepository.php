<?php

	namespace App\Repositories;

	use App\Models\SemesterAdmission;
    use Domain\Repository\ISemesterRepository;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Support\Facades\DB;

    class SemesterRepository implements ISemesterRepository
	{

        public function GetAllSemesterYears(): Collection
        {
            return SemesterAdmission::all();
        }


        public function CountAllTermSemester(string $semester, int $start, int $end): int
        {
            return SemesterAdmission::where([
                'semester' => $semester, 'academic_year_start' => $start, 'academic_year_end' => $end
            ])->count();
        }
    }
