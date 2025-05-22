<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Models\Course;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Http\Response;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class CourseController extends Controller
    {


        public function index(): View
        {
            $courses = Course::orderBy('created_at', 'desc')->paginate(10);

            return view('course.index')->with([
                'courses' => $courses
            ]);
        }

        public function create(): View
        {
            $document_types = Course::documentTypeLists();

            return view('course.create')->with([
                'document_types' => $document_types
            ]);
        }

        public function update(Request $request, $id): RedirectResponse
        {
            $val = Validator::make($request->all(), [
                'code'        => 'required',
                'description' => 'required',
                'document_type' => 'required'
            ]);
            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }


            Course::find($id)->update([
                'code'        => $request->input('code'),
                'description' => $request->input('description'),
                'document_type' => $request->input('document_type')
            ]);

            event(new LogActionEvent([
                'user_id' =>  Auth::id(),
                'action' => 'Updated department information.'
            ]));


            return redirect('course')->with('alert-info', 'Record has been updated successfully');
        }


        public function store(Request $request): RedirectResponse
        {
            $val = Validator::make($request->all(), [
                'code'        => 'required',
                'description' => 'required',
                'document_type' => 'required'
            ]);
            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }


            Course::create([
                'code'          => $request->input('code'),
                'description'   => $request->input('description'),
                'document_type' => $request->input('document_type')
            ]);


            event(new LogActionEvent([
                'user_id' =>  Auth::id(),
                'action' => 'Added new department.'
            ]));

            return redirect('course')->with('alert-success', 'New record has been created successfully.');


        }

        public function show($id): View
        {

            $course = Course::find($id);
            $document_types = Course::documentTypeLists();


            return view('course.edit')->with([
                'course'         => $course,
                'document_types' => $document_types
            ]);
        }

        public function destroy($id): JsonResponse
        {
            Course::destroy($id);
            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            event(new LogActionEvent([
                'user_id' =>  Auth::id(),
                'action' => 'Delete department data .'
            ]));

            return response()->json([
                'success' => true
            ]);
        }

    }
