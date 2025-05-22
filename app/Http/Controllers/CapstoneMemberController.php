<?php

    namespace App\Http\Controllers;

    use App\Models\CapstoneArchive;
    use App\Models\CapstoneMember;
    use App\Models\Course;
    use App\Models\Student;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class CapstoneMemberController
    {

        public function index(): View|RedirectResponse
        {

            $archive = CapstoneArchive::find(request()->input('archive-id'));

            if (!$archive) return redirect('capstone-archive');

            $members = CapstoneMember::with(['Student', 'CapstoneArchive'])->where([
                'archive_id' => $archive->id
            ])->get();

            return view('capstone-member.index')->with([
                'archive' => $archive,
                'members' => $members
            ]);
        }

        public function create(): View|RedirectResponse
        {

            $archive  = CapstoneArchive::find(request()->input('archive-id'));
            $students = Student::selectAllStudents();

            if (!$archive) return redirect('capstone-archive');

            return view('capstone-member.create')->with([
                'archive'  => $archive,
                'students' => $students
            ]);
        }


        public function store(Request $request)
        {

            $val = Validator::make($request->all(), [
                'archive-id' => 'required',
                'student_id' => 'required|string',
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }


            $archive_id = $request->input('archive-id');

            CapstoneMember::create([
                'archive_id' => $archive_id,
                'student_id' => $request->input('student_id'),
            ]);


            return redirect('capstone-member?archive-id=' . $archive_id)->with(
                'alert-success', 'New member has been added successfully.'
            );

        }


        public function destroy($id): JsonResponse
        {
            CapstoneMember::destroy($id);

            Session::flash('alert-danger', 'Member has been remove successfully.');

            return response()->json([
                'success' => true
            ]);
        }


    }
