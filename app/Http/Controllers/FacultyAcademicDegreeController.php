<?php

    namespace App\Http\Controllers;

    use App\Models\FacultyDegree;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Validator;

    class FacultyAcademicDegreeController extends Controller
    {

        protected IFacultyRepository $facultyRepository;

        public function __construct(IFacultyRepository $facultyRepository)
        {
            $this->facultyRepository = $facultyRepository;
        }


        public function index()
        {

            return view('faculty-academic_degree.index');

        }

        public function create()
        {

            $degrees = $this->facultyRepository->getAllAcademicDegrees()->mapWithKeys(function ($i) {
                return [$i->id => $i->getProgram()];
            });


            return view('faculty-academic_degree.create')->with([
                'id'      => request('faculty-id'),
                'degrees' => $degrees
            ]);

        }


        public function store(Request $req): RedirectResponse
        {

            $val = Validator::make($req->all(), [
                "degree"         => "required",
                "major"          => "required",
                "institution"    => "required",
                "year_graduated" => "required",
                "academic_honor" => "nullable",
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $faculty_id = request()->input('faculty_id');

            FacultyDegree::create([
                'faculty_id'         => $faculty_id,
                'academic_degree_id' => request()->input('degree'),
                'major'              => request()->input('major'),
                'institution'        => request()->input('institution'),
                'year_graduated'     => request()->input('year_graduated'),
                'academic_honor'     => request()->input('academic_honor') ?? "",
            ]);

            return Redirect::to('faculty-info?id=' . $faculty_id)->with('alert-info', 'The record has been updated successfully.');

        }

        public function show($id)
        {

            $faculty_degree = FacultyDegree::find($id);

            $degrees = $this->facultyRepository->getAllAcademicDegrees()->mapWithKeys(function ($i) {
                return [$i->id => $i->getProgram()];
            });

            return view('faculty-academic_degree.edit')->with([
                'id'             => $faculty_degree->faculty_id,
                'degrees'        => $degrees,
                'faculty_degree' => $faculty_degree

            ]);

        }


        public function update(Request $req, $id): RedirectResponse
        {

            $val = Validator::make($req->all(), [
                "degree"         => "required",
                "major"          => "required",
                "institution"    => "required",
                "year_graduated" => "required",
                "academic_honor" => "nullable",
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $faculty_degree = FacultyDegree::find($id);


            FacultyDegree::where(['id' => $id])->update([
                'academic_degree_id' => request()->input('degree'),
                'major'              => request()->input('major'),
                'institution'        => request()->input('institution'),
                'year_graduated'     => request()->input('year_graduated'),
                'academic_honor'     => request()->input('academic_honor') ?? "",
            ]);

            return Redirect::to('faculty-info?id=' . $faculty_degree->faculty_id)->with('alert-info', 'The record has been updated successfully.');

        }


    }
