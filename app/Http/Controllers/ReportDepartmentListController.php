<?php

    namespace App\Http\Controllers;

    use Domain\Repository\IDepartmentRepository;

    class ReportDepartmentListController extends Controller
    {
        protected IDepartmentRepository $departmentRepository;


        public function __construct(IDepartmentRepository $departmentRepository)
        {
            $this->departmentRepository = $departmentRepository;
        }


        public function index()
        {

            $departments = $this->departmentRepository->all();

            return view('report.list_all_department')->with([
                'departments' => $departments
            ]);
        }
    }
