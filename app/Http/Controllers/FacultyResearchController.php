<?php

    namespace App\Http\Controllers;

    use Domain\Aggregate\Faculty\Entity\ResearchPresentation;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Domain\Aggregate\Faculty\ValueObject\ResearchFile;
    use Illuminate\Http\Request;

    class FacultyResearchController extends Controller
    {
        protected IFacultyRepository $facultyRepository;

        public function __construct(IFacultyRepository $facultyRepository)
        {
            $this->facultyRepository = $facultyRepository;
        }


        public function index()
        {
            $id          = request()->input('id');
            $publication = $this->facultyRepository->findByResearch($id);
            $faculty_id = request()->input('faculty_id');


            return view('faculty-research.index')->with([
                'rp'         => $publication,
                'faculty_id' => $faculty_id,
                'id'         => $id
            ]);
        }
    }
