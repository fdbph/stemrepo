<?php

    namespace App\Providers;


    use App\Repositories\AcademicDepartmentRepository;
    use App\Repositories\ArchiveRepository;
    use App\Repositories\DepartmentRepository;
    use App\Repositories\FacultyRepository;
    use App\Repositories\SemesterRepository;
    use App\Repositories\StudentRepository;
    use App\Repositories\UserRepository;
    use Domain\Aggregate\AcademicDepartment\Repository\IAcademicDepartmentRepository;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Repository\IArchiveRepository;
    use Domain\Repository\IDepartmentRepository;
    use Domain\Repository\ISemesterRepository;
    use Domain\Repository\IStudentRepository;
    use Domain\Repository\IUserRepository;
    use Illuminate\Support\ServiceProvider;

    class RepositoryServiceProvider extends ServiceProvider
    {
        /**
         * Register services.
         *
         * @return void
         */
        public function register()
        {
            //
        }

        /**
         * Bootstrap services.
         *
         * @return void
         */
        public function boot()
        {

            $this->app->bind(
                ISemesterRepository::class,
                SemesterRepository::class
            );

            $this->app->bind(
                IUserRepository::class,
                UserRepository::class
            );


            $this->app->bind(
                IArchiveRepository::class,
                ArchiveRepository::class
            );


            $this->app->bind(
                IDepartmentRepository::class,
                DepartmentRepository::class
            );


            $this->app->bind(
                IFacultyRepository::class,
                FacultyRepository::class
            );


            $this->app->bind(
                IStudentRepository::class,
                StudentRepository::class
            );

            $this->app->bind(
                IAcademicDepartmentRepository::class,
                AcademicDepartmentRepository::class
            );


        }
    }
