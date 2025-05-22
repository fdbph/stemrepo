<?php

    namespace App\Repositories;

    use App\Models\User as UserDB;
    use Domain\Entities\User;
    use Domain\Repository\IUserRepository;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Facades\DB;

    class UserRepository implements IUserRepository
    {

        protected UserDB $model;

        public function __construct()
        {
            $this->model = new UserDB();
        }


        public function FindByUsername(string $username): Model
        {
            return UserDB::where(['username' => $username])->first();
        }


        public function GetAllUserCompleteInfo(): array
        {

        }


        public function countAll(): int
        {
            return $this->model::all()->count();
        }

        public function SaveStudentUser(User $user): void
        {
            $this->Save($user);
            DB::table('students')->insert([

            ]);
        }

        public function SaveFacultyUser(User $user): void
        {
            // TODO: Implement SaveFacultyUser() method.
        }

        public function SaveAdminUser(User $user): void
        {
            // TODO: Implement SaveAdminUser() method.
        }

        public function Save(User $user): void
        {
            $this->model->create([
                'id'       => $user->getId(),
                'username' => $user->getUsername(),
                'password' => $user->getHashPassword(),
                'role'     => $user->getRole(),
            ]);
        }
    }
