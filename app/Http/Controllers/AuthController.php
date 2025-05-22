<?php

    namespace App\Http\Controllers;

    use Domain\Repository\IUserRepository;
    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Session;
    use Illuminate\Support\Facades\Validator;

    class AuthController extends Controller
    {

        protected IUserRepository $user;


        public function __construct(IUserRepository $user)
        {
            $this->user = $user;
        }


        public function login(Request $request)
        {
            $val = Validator::make($request->all(), [
                'username' => 'required|exists:users,username',
                'password' => 'required'
            ]);
            if ($val->fails()) {
                return back()->withErrors($val)->withInput();
            }

            $username = $request->input('username');
            $password = $request->input('password');

            $user = $this->user->FindByUsername($username);


            if (!Hash::check($password, $user->password)) {
                return redirect('login')->with('alert-danger', 'Wrong password. Please try again');
            }

            session(['user' => (object)[
                'username' => $user->username,
                'role'     => $user->role
            ]]);

            Auth::login($user);

            if ($user->role == 'student') {
                return redirect('/archive');
            }

            return redirect('dashboard');


        }

        public function logout() : RedirectResponse
        {
             Auth::logout();
            return redirect()->to('/login');
        }
    }
