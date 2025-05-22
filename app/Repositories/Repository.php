<?php

    namespace App\Repositories;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Facades\DB;

    use Illuminate\Support\Facades\App;

    abstract class Repository
    {
        protected Model $model;

        public function __construct(Model $model)
        {
            $this->model = $model;
        }

        public function delete_table(string $table): void
        {
            DB::table($table)->whereNotNull('created_at')->delete();
        }


    }
