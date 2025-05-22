<?php

    namespace App\Http\Controllers;

    use App\Models\CapstoneArchive;
    use App\Models\CapstoneMember;
    use App\Models\Course;
    use App\Models\Student;
    use App\Models\User;
    use Domain\Repository\IArchiveRepository;
    use Illuminate\Contracts\Pagination\LengthAwarePaginator;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class CapstoneArchiveController extends Controller
    {


        protected IArchiveRepository $archiveRepository;

        public function __construct(IArchiveRepository $archiveRepository)
        {
            $this->archiveRepository = $archiveRepository;
        }


        public function index()
        {

            $user = User::with(["DepartmentCoordinator"])->where(['id' => Auth::user()->id])->first();

            $search = request()->input('search');
            $type = request()->input('type');


            if ($user->role == "librarian") {
                $archives = $this->librarian_archive_query($search, $type);

            } else {
                $archives = $this->coordinator_archive_query($user, $search, $type);
            }


            return view('capstone-archive.index')->with([
                'archives' => $archives
            ]);
        }

        private function librarian_archive_query($search, $type): LengthAwarePaginator
        {
            if (!empty($search) && !empty($type)) {

                return $this->archiveRepository->search($type, $search);
            }


            return CapstoneArchive::with(['Course', 'Researcher'])->paginate(5);
        }

        private function coordinator_archive_query($user, $search, $type): LengthAwarePaginator
        {
            if ($search && $type) {
                return CapstoneArchive::with(['Course', 'Researcher'])->where([
                    'course_id' => $user->DepartmentCoordinator->course_id
                ])->paginate(5);
            }

            return CapstoneArchive::with(['Course', 'Researcher'])->where([
                'course_id' => $user->DepartmentCoordinator->course_id
            ])->paginate(5);
        }

        public function show($id): View
        {

            $archive = CapstoneArchive::with(['Course'])->where('id', $id)->first();


            return view('capstone-archive.edit')->with([
                'courses' => Course::selectAllCourses(),
                'archive' => $archive
            ]);
        }

        public function store(Request $request): RedirectResponse
        {

            $val = Validator::make($request->all(), [
                'title'        => 'required|string',
                'description'  => 'required|string',
                'school_start' => 'required|integer',
                'school_end'   => 'required|integer',
                "file"         => "required|mimes:pdf",
                'course_id'    => 'required',
                'student'      => 'required',
            ]);

            if ($val->fails()) {

                return back()->withErrors($val)->withInput();
            }


            $file = $request->file('file');


            $archive = CapstoneArchive::create([
                'course_id'    => $request->input('course_id'),
                'title'        => $request->input('title'),
                'description'  => $request->input('description'),
                'upload_path'  => $file->getClientOriginalName(),
                'school_start' => $request->input('school_start'),
                'school_end'   => $request->input('school_end')
            ]);

            CapstoneMember::create([
                'archive_id' => $archive->id,
                'student_id' => $request->input('student'),
            ]);

            $file->move('archives', $file->getClientOriginalName());



            return redirect('capstone-archive')->with('alert-success', 'New record has been created successfully.');


        }

        public function create(): View
        {

            return view('capstone-archive.create')->with([
                'courses'  => Course::selectAllCourses(),
                'students' => Student::selectAllStudents()
            ]);
        }

        public function update(Request $request, $id): RedirectResponse
        {
            $val = Validator::make($request->all(), [
                'title'        => 'required|string',
                'description'  => 'required|string',
                'school_start' => 'required|integer',
                'school_end'   => 'required|integer',
                "file"         => "sometimes|file",
                'course_id'    => 'required',
            ]);


            if ($val->fails()) {

                return back()->withErrors($val)->withInput();
            }

            CapstoneArchive::find($id)->update([
                'course_id'    => $request->input('course_id'),
                'title'        => $request->input('title'),
                'description'  => $request->input('description'),
                'school_start' => $request->input('school_start'),
                'school_end'   => $request->input('school_end')
            ]);

            if ($request->file('file')) {

                $file = $request->file('file');

                CapstoneArchive::find($id)->update([
                    'upload_path' => $file->getClientOriginalName()
                ]);

                $file->move('archives', $file->getClientOriginalName());
            }

            return redirect('capstone-archive')->with('alert-info', 'Record has been updated successfully');
        }

        public function destroy($id)
        {
            CapstoneArchive::destroy($id);
            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            return response()->json([
                'success' => true
            ]);

        }

    }
