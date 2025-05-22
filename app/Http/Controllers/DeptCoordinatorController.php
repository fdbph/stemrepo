<?php

    namespace App\Http\Controllers;

    use App\Models\Course;
    use App\Models\DepartmentCoordinator;
    use App\Models\User;
    use App\Models\UserInfo;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class DeptCoordinatorController extends Controller
    {
        public function index(): View
        {
            $coordinators = DepartmentCoordinator::paginate(5);

            return view('dept-coordinator.index')->with([
                'coordinators' => $coordinators
            ]);
        }

        public function create(): View
        {
            $courses = Course::selectAllCourses();

            return view('dept-coordinator.create')->with([
                'courses' => $courses
            ]);
        }

        public function store(Request $request)
        {
            $val = Validator::make($request->all(), [
                'firstname' => 'required',
                'lastname'  => 'required',
                'gender'    => 'required',
                'course_id' => 'required',
                'username'  => 'required',
                'password'  => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $course_id = $request->input('course_id');

            $course = DepartmentCoordinator::where(['course_id' => $course_id])->first();

            if ($course) {
                return redirect('dept-coordinator')->with(
                    'alert-danger',
                    'One coordinator per course.'
                );
            }



            $user = User::create([
                'username' => $request->input('username'),
                'password' => Hash::make($request->input('password')),
                'role'     => 'coor'
            ]);

            UserInfo::create([
                'user_id'   => $user->id,
                'firstname' => $request->input('firstname'),
                'lastname'  => $request->input('lastname')
            ]);

            DepartmentCoordinator::create([
                'user_id'   => $user->id,
                'firstname' => $request->input('firstname'),
                'lastname'  => $request->input('lastname'),
                'gender'    => $request->input('gender'),
                'course_id' => $request->input('course_id'),
            ]);


            return redirect('dept-coordinator')->with('alert-success', 'New record has been created successfully');
        }

        public function show($id)
        {
            $coor = DepartmentCoordinator::with('User')->where('id', $id)->first();

            return view('dept-coordinator.edit')->with([
                'courses' => Course::selectAllCourses(),
                'coor'    => $coor
            ]);
        }


        public function update(Request $request, $id)
        {
            $val = Validator::make($request->all(), [
                'firstname' => 'required',
                'lastname'  => 'required',
                'gender'    => 'required',
                'course_id' => 'required',
                'username'  => 'required',
                'password'  => 'sometimes'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $password = $request->input('password');


            $dep = DepartmentCoordinator::find($id);

            $dep->update([
                'firstname' => $request->input('firstname'),
                'lastname'  => $request->input('lastname'),
                'gender'    => $request->input('gender'),
                'course_id' => $request->input('course_id'),
            ]);

            User::find($dep->user_id)->update([
                'username' => $request->input('username')
            ]);

            UserInfo::updateOrCreate([
                'user_id' => $dep->user_id,
            ],[
                'user_id' => $dep->user_id,
                'firstname' => $request->input('firstname'),
                'lastname'  => $request->input('lastname'),
            ]);

            if ($password) {
                User::find($dep->user_id)->update([
                    'password' => Hash::make($password)
                ]);
            }


            return redirect('dept-coordinator')->with('alert-info', 'Record has been updated successfully');

        }

        public function destroy($id)
        {

            $dept = DepartmentCoordinator::find($id);

            User::destroy($dept->user_id);
            DepartmentCoordinator::destroy($id);
            UserInfo::where('id', $id)->delete();
            Session::flash('alert-danger', 'Record has been has been deleted successfully.');

            return response()->json([
                'success' => true
            ]);
        }


    }
