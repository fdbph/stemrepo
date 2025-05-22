<?php

    namespace App\Http\Controllers;

    use App\Models\StudentResearchPresentation;
    use App\Models\StudentResearchPublication;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Validator;

    class StudentResearchPresentationController extends Controller
    {
        public function create(Request $request)
        {

            $val = Validator::make($request->all(), [
                'date'            => 'required',
                'venue'           => 'required',
                'conference_name' => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }


            $student_id = $request->input('student-id');

            $research = StudentResearchPublication::where(['student_id' => $student_id])->first();
            $pub_info = $research?->StudentResearchPublicationInfo;

            if (!$pub_info) {
                return redirect('/student-academic-milestone?student-id=' . $student_id)
                    ->with('alert-danger', 'Add research and publication first!');
            }

            StudentResearchPresentation::updateOrCreate(['student_research_publication_info_id' => $pub_info->id], [
                'student_research_publication_info_id' => $pub_info->id,
                'date'                                 => $request->input('date'),
                'venue'                                => $request->input('venue'),
                'conference_name'                      => $request->input('conference_name'),
            ]);


            return redirect('/student-academic-milestone?student-id=' . $student_id)
                ->with('alert-info', 'Record has been updated successfully');

        }
    }
