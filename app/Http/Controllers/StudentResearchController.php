<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use Domain\Entities\DocumentArchive;
    use Domain\Repository\IArchiveRepository;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Validator;

    class StudentResearchController extends Controller
    {

        protected IArchiveRepository $archiveRepository;


        public function __construct(IArchiveRepository $archiveRepository)
        {
            $this->archiveRepository = $archiveRepository;
        }


        public function create(Request $req)
        {


            $val = Validator::make($req->all(), [
                'title'         => 'required',
                'research_file' => 'required|file|mimes:pdf'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }


            $student_id = $req->input('student-id');

            $title      = $req->input('title');

            $archive = new DocumentArchive(
                $title,
                $title,
                'pdf',
            );

            $archive->setUploadFile($req->file('research_file'));

            $archive->uploadFile();

            $this->archiveRepository->SaveStudentResearch($archive, $title, $student_id);


            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Upload Student Research File.'
            ]));


            return redirect('/student-academic-milestone?student-id=' . $student_id)
                ->with('alert-info', 'Record has been updated successfully');



        }
    }
