<?php

    namespace App\Http\Controllers;

    use App\Models\FacultyResearchPresentation;
    use App\Models\FacultyResearchPublication;
    use App\Models\FacultyResearchPublicationInfo;
    use Domain\Aggregate\Faculty\Entity\ResearchPresentation;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Error;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Validator;

    class FacultyResearchPresentationController extends Controller
    {
        protected IFacultyRepository $facultyRepository;


        public function __construct(IFacultyRepository $facultyRepository)
        {
            $this->facultyRepository = $facultyRepository;
        }


        public function store(Request $req)
        {
            try {
                $val = Validator::make($req->all(), [
                    'id'              => 'required',
                    'date'            => 'required',
                    'venue'           => 'required',
                    'conference_name' => 'required'
                ]);

                if ($val->fails()) {
                    return back()->withErrors($val)->withInput();
                }
                $id = $req->input('id');


                $research = FacultyResearchPublication::with(['FacultyResearchPublicationInfo'])->where(['id' => $id])->first();

                if (!$research) throw new Error('Fill in the research title first!');
                if (!$research->FacultyResearchPublicationInfo) throw new Error('Add publication info first!');


                FacultyResearchPresentation::create([
                    'faculty_research_publication_id' => $research->id,
                    'date'                            => $req->input('date'),
                    'venue'                           => $req->input('venue'),
                    'conference_name'                 => $req->input('conference_name'),
                ]);

                $faculty_id = $research->faculty_id;

                return Redirect::to("/faculty-research?id=" . $id . "&faculty_id=" . $faculty_id)
                    ->with('alert-info', 'Record has been updated successfully');


            } catch (Error $error) {
                return back()->withErrors($error->getMessage())->withInput();

            }

        }
    }
