<?php

    namespace App\Http\Controllers;

    use App\Events\LogActionEvent;
    use App\Models\DepartmentCoordinator;
    use App\Models\User as UserDB;
    use App\Models\UserInfo;
    use Domain\Entities\User;
    use Domain\Repository\IUserRepository;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;
    use Illuminate\View\View;

    class UserController extends Controller
    {

        protected IUserRepository $userRepository;


        public function __construct(IUserRepository $userRepository)
        {
            $this->userRepository = $userRepository;
        }


        public function index(): View
        {
            $users = UserDB::with('UserInfo')->paginate(5);

            return view('user.index')->with([
                'users' => $users
            ]);
        }

        public function create(): View
        {
            return view('user.create');
        }

        public function store(Request $request): RedirectResponse
        {
            $val = Validator::make($request->all(), [
                'username'  => 'required|unique:users,username',
                'password'  => 'required',
                'firstname' => 'required',
                'lastname'  => 'required',
                'role'      => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $role = $request->input('role');

            $user = new User(
                $request->input('username'),
                $request->input('password'),
                $role
            );

            $this->userRepository->Save($user);

            UserInfo::create([
                'user_id'   => $user->getId(),
                'firstname' => $request->input('firstname'),
                'lastname'  => $request->input('lastname'),
            ]);


            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Added new user information.'
            ]));

            return redirect('users')->with('alert-success', 'New user has been created successfully.');
        }


        public function show($id): View
        {
            $user = UserDB::with(['UserInfo'])->where('id', $id)->first();

            return view('user.edit', [
                'user' => $user
            ]);
        }

        public function update(Request $request, $id): RedirectResponse
        {

            $val = Validator::make($request->all(), [
                'username'  => 'required',
                'firstname' => 'required',
                'lastname'  => 'required',
                'role'      => 'required'
            ]);

            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            UserDB::where('id', $id)->update([
                'username' => $request->input('username'),
                'role'     => $request->input('role'),
            ]);

            if ($request->input('password')) {
                UserDB::where('id', $id)->update([
                    'password' => Hash::make($request->input('password')),
                ]);
            }


            UserInfo::where('user_id', $id)->delete();
            UserInfo::create([
                'user_id'   => $id,
                'firstname' => $request->input('firstname'),
                'lastname'  => $request->input('lastname')
            ]);

            if ($request->input('role') == "coor") {
                DepartmentCoordinator::where('user_id', $id)->update([
                    'firstname' => $request->input('firstname'),
                    'lastname'  => $request->input('lastname')
                ]);
            }

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Updated user information.'
            ]));


            return redirect('users')->with('alert-info', 'User has been updated successfully.');
        }


        public function destroy($id): JsonResponse
        {

            UserDB::destroy($id);

            Session::flash('alert-danger', 'User has been has been deleted successfully.');

            event(new LogActionEvent([
                'user_id' => Auth::id(),
                'action'  => 'Deleted user data.'
            ]));


            return response()->json([
                'success' => true
            ]);
        }


    }
