<?php

    namespace Domain\Repository;

    use Domain\Entities\User;
    use Illuminate\Database\Eloquent\Model;

    interface IUserRepository
    {
        public function FindByUsername(string $username): Model;

        public function GetAllUserCompleteInfo(): array;

        public function countAll(): int;

        public function SaveStudentUser(User $user): void;

        public function SaveFacultyUser(User $user): void;

        public function SaveAdminUser(User $user): void;

        public function Save(User $user): void;

    }
