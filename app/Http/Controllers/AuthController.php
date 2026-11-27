<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(){
        return view('login');
    }

    public function login(Request $request){
        $akun = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required'
            ]
        );
        if(auth()->attempt($akun)){
            $request->session()->regenerate();
            return redirect()->route('products.index')->with('success', 'Login Berhasil');
        };

        return back()->withErrors([
            'loginError' => 'Login Gagal, Silahkan Cek Kembali Email dan Password Anda'
        ]);
    }

    public function logout(Request $request){
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logout Berhasil');
    }
}
