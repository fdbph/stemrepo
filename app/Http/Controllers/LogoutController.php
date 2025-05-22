<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\RedirectResponse;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;

    class LogoutController extends Controller
    {
        public function destroy() : RedirectResponse {
            Auth::logout();
            return redirect('/login');
        }
    }
