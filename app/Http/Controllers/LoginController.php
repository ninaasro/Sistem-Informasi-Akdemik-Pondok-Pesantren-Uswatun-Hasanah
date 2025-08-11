<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect('/');
        } else {
            return view('login');
        }
    }

    public function actionlogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/');
        }

        // Kirim pesan error ke session untuk ditampilkan dengan SweetAlert
        return back()->with('error', 'Email atau password salah!');
    }

    public function actionlogout()
    {
        Auth::logout();
        return redirect('/login');
    }
}