<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{


    public function showLogin()
    {
      if (Auth::check()) {
        return redirect('/dashboard');
    } else {
        return view('login');
    }

    }

    public function actionlogin(Request $request)
    {
      $data = [
        'email' => $request->email,
        'password' => $request->password,
    ];

    if (Auth::Attempt($data)) {
        return redirect('/dashboard')->with('success', 'Login Berhasil!');
    } else {
        return redirect('/login')->with('error', 'Login Gagal !, Email atau Password yang Anda masukkan salah');
    }
    }


    public function actionLogout()
    {
     Auth::logout();
     return redirect('/login')->with('success', 'Anda Berhasil Logout');
    }

}
