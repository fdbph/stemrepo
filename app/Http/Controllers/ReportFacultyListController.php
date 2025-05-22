<?php

    namespace App\Http\Controllers;

    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;

    class ReportFacultyListController extends Controller
    {
        protected IFacultyRepository $facultyRepository;


        public function __construct(IFacultyRepository $facultyRepository)
        {
            $this->facultyRepository = $facultyRepository;
        }


        public function index()
        {

            $faculties = $this->facultyRepository->all();

            return view('report.list_all_faculty')->with([
                'faculties' => $faculties
            ]);

        }
    }
