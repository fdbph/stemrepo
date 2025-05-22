<?php

    namespace App\Repositories;

    use App\Models\Course;
    use Domain\Repository\IDepartmentRepository;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Support\Facades\DB;

    class DepartmentRepository implements IDepartmentRepository
    {



        public function countAllDepartments(): int
        {
            return DB::table('courses')->count();
        }

        public function all(): Collection
        {
           return Course::all();
        }
    }
