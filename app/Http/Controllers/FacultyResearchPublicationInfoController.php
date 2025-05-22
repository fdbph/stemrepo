<?php

    namespace App\Http\Controllers;

    use App\Models\FacultyResearchPublication;
    use App\Models\FacultyResearchPublicationInfo;
    use Domain\Aggregate\Faculty\Entity\PublicationResearch;
    use Domain\Aggregate\Faculty\Repository\IFacultyRepository;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Validator;

    class FacultyResearchPublicationInfoController extends Controller
    {

        protected IFacultyRepository $facultyRepository;

        public function __construct(IFacultyRepository $facultyRepository)
        {
            $this->facultyRepository = $facultyRepository;
        }


        public function store(Request $request)
        {
            $val = Validator::make($request->all(), [
                'date'    => 'required',
                'journal' => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }
            $id = $request->input('id');

            $research = FacultyResearchPublication::find($id);

            if(!$research) {
                return Redirect::to("faculty-research?faculty-id=" . $research->faculty_id)
                    ->with('alert-danger', 'Add research title and upload the file first!');
            }


            FacultyResearchPublicationInfo::where(['faculty_research_publication_id' => $research->id])->delete();
            FacultyResearchPublicationInfo::create([
                'faculty_research_publication_id' => $research->id,
                'date'                            => $request->input('date'),
                'journal'                         => $request->input('journal')
            ]);

            return Redirect::to("/faculty-research?id=".$id."&faculty_id=".$research->faculty_id)
                ->with('alert-info', 'Record has been updated successfully');


        }
    }
