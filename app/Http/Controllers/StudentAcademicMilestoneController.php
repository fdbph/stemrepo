<?php

    namespace App\Http\Controllers;

    use App\Http\Requests\StoreStudentAcademicMilestoneRequest;
    use App\Http\Requests\UpdateStudentAcademicMilestoneRequest;
    use App\Models\Student;
    use App\Models\StudentAcademicMilestone;
    use Illuminate\Http\Request;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Redirect;
    use Illuminate\Support\Facades\Validator;

    class StudentAcademicMilestoneController extends Controller
    {
        /**
         * Display a listing of the resource.
         *
         * @return Response
         */
        public function index()
        {

            $student_id = request()->input('student-id');


            $student = Student::where(['id' => $student_id])->with([
                'StudentResearchPublication.StudentResearchPublicationInfo.StudentResearchPresentation'
            ])->first();


            $publication = $student->StudentResearchPublication;

            $publication_info      = $publication?->StudentResearchPublicationInfo;
            $research_presentation = $publication_info?->StudentResearchPresentation;

            return view('student-academic-milestone.index')->with([
                'student_id'                => $student_id,
                'research_publication'      => $publication,
                'research_publication_info' => $publication_info,
                'research_presentation'     => $research_presentation
            ]);
        }

        /**
         * Show the form for creating a new resource.
         *
         * @return Response
         */
        public function create()
        {
            //
        }

        /**
         * Store a newly created resource in storage.
         *
         * @param StoreStudentAcademicMilestoneRequest $request
         * @return Response
         */
        public function store(Request $request)
        {

            $val = Validator::make($request->all(), [
                'research_title'          => 'required',
                'comprehensive_exam_date' => 'nullable',
                'concept_date'            => 'nullable',
                'proposal_date'           => 'nullable',
                'final_defense_date'      => 'nullable'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }
            $student_id = $request->input('student-id');


            StudentAcademicMilestone::updateOrCreate([
                'student_id' => $student_id,
            ], [
                'student_id'              => $student_id,
                'research_title'          => $request->input('research_title'),
                'comprehensive_exam_date' => $request->input('comprehensive_exam_date'),
                'concept_date'            => $request->input('concept_date'),
                'proposal_date'           => $request->input('proposal_date'),
                'final_defense_date'      => $request->input('final_defense_date'),
            ]);

            return Redirect::to("student-academic-milestone?student-id=" . $student_id)
                ->with('alert-info', 'Student Academic Milestone updated successfully.');


        }

        /**
         * Display the specified resource.
         *
         * @param StudentAcademicMilestone $studentAcademicMilestone
         * @return Response
         */
        public function show(StudentAcademicMilestone $studentAcademicMilestone)
        {
            //
        }

        /**
         * Show the form for editing the specified resource.
         *
         * @param StudentAcademicMilestone $studentAcademicMilestone
         * @return Response
         */
        public function edit(StudentAcademicMilestone $studentAcademicMilestone)
        {
            //
        }

        /**
         * Update the specified resource in storage.
         *
         * @param UpdateStudentAcademicMilestoneRequest $request
         * @param StudentAcademicMilestone $studentAcademicMilestone
         * @return Response
         */
        public function update(UpdateStudentAcademicMilestoneRequest $request, StudentAcademicMilestone $studentAcademicMilestone)
        {
            //
        }

        /**
         * Remove the specified resource from storage.
         *
         * @param StudentAcademicMilestone $studentAcademicMilestone
         * @return Response
         */
        public function destroy(StudentAcademicMilestone $studentAcademicMilestone)
        {
            //
        }
    }
