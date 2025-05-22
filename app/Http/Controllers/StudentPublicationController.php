<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Models\StudentResearchPublication;
    use App\Models\StudentResearchPublicationInfo;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Validator;

    class StudentPublicationController extends Controller
    {
        public function create(Request $request)
        {
            $val = Validator::make($request->all(), [
                'date'    => 'required',
                'journal' => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $student_id = $request->input('student-id');

            $research = StudentResearchPublication::where(['student_id' => $student_id])->first();


            if (!$research) {
                return redirect('/student-academic-milestone?student-id=' . $student_id)
                    ->with('alert-danger', 'Add research title and upload the file first!');
            }

            StudentResearchPublicationInfo::updateOrCreate(['student_research_publication_id' => $research->id], [
                'student_research_publication_id' => $research->id,
                'date'                            => $request->input('date'),
                'journal'                         => $request->input('journal')
            ]);

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Upload Student Research File.'
            ]));


            return redirect('/student-academic-milestone?student-id=' . $student_id)
                ->with('alert-info', 'Record has been updated successfully');


        }
    }
