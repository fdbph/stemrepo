<?php

    namespace App\Services;

    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Repository\IArchiveRepository;
    use Domain\Repository\IDepartmentRepository;
    use Domain\Repository\IUserRepository;

    class CountRecordService
    {

        protected IArchiveRepository $archiveRepository;
        protected IUserRepository $userRepository;
        protected IDepartmentRepository $departmentRepository;
        protected IFacultyRepository $facultyRepository;


        public function __construct(IArchiveRepository $archiveRepository, IUserRepository $userRepository, IDepartmentRepository $departmentRepository, IFacultyRepository $facultyRepository)
        {
            $this->archiveRepository    = $archiveRepository;
            $this->userRepository       = $userRepository;
            $this->departmentRepository = $departmentRepository;
            $this->facultyRepository    = $facultyRepository;
        }


        public function totalUsers(): int
        {
            return $this->userRepository->countAll();
        }

        public function totalStudents(): int
        {
            return $this->archiveRepository->CountAllArchiveOwner();
        }

        public function totalDepartments(): int
        {
            return $this->departmentRepository->countAllDepartments();
        }

        public function totalArchives(): int
        {
            return 0;
        }

        public function numberOfFacultyTitles() : array
        {


            $faculty = $this->facultyRepository->GetAllListOfAcadDegrees();

            dd($faculty);




            return [];
        }


    }
