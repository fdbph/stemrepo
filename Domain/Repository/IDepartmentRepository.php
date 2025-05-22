<?php

    namespace Domain\Repository;

    use Illuminate\Database\Eloquent\Collection;

    interface IDepartmentRepository
    {

        public function countAllDepartments(): int;

        public function all(): Collection;


    }
