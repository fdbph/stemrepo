<?php

    namespace App\Http\Controllers;

    use Domain\Repository\IStudentRepository;
    use Illuminate\Http\Request;

    class ReportStudentListController extends Controller
    {


        protected IStudentRepository $studentRepository;


        public function __construct(IStudentRepository $studentRepository)
        {
            $this->studentRepository = $studentRepository;
        }


        public function index()
        {

            $students = $this->studentRepository->all();

            return view('report.list_all_student')->with([
                'students' => $students
            ]);

        }
    }
