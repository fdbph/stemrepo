<?php

	namespace App\Services;

	use Domain\Repository\ISemesterRepository;

    class SemesterService
	{

        protected ISemesterRepository $semesterRepository;


        public function __construct(ISemesterRepository $semesterRepository)
        {
            $this->semesterRepository = $semesterRepository;
        }


        public function getSchoolYears() : array {
            $school_years = [];

            $semesters = $this->semesterRepository->GetAllSemesterYears();

            foreach ($semesters as $sem) {
                $school_years[] = $sem->getYearTerm();
            }

            return $school_years;
        }
	}
