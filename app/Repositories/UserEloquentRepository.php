<?php

    namespace App\Repositories;

    use App\Models\User;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;

    class UserEloquentRepository extends Repository
    {

        public function __construct(User $user)
        {
            $this->model = $user;
            parent::__construct($user);
        }

        public function save(Request $req)
        {

        }

    }
