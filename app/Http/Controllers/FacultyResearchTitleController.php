<?php

    namespace App\Http\Controllers;

    use App\Models\FacultyResearchPublication;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Validator;

    class FacultyResearchTitleController extends Controller
    {

        protected IFacultyRepository $facultyRepository;


        public function __construct(IFacultyRepository $facultyRepository)
        {
            $this->facultyRepository = $facultyRepository;
        }


        public function create(Request $req): RedirectResponse
        {
            $val = Validator::make($req->all(), [
                'title'         => 'required',
                'research_file' => 'file|mimes:pdf'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $file = request()->file('research_file');

            $filename = $file?->getClientOriginalName();
            $faculty_id = $req->input('faculty-id');

            if ($filename) {
                $file->move(public_path() . '/archives/', $filename);
            }

            FacultyResearchPublication::create([
                'faculty_id'    => $faculty_id,
                'title'         => $req->input('title'),
                'research_file' => $file?->getClientOriginalName() ?? "",
            ]);

            return redirect("/faculty-info?id=" . $faculty_id)
                ->with('alert-info', 'Record has been updated successfully');
        }
    }
