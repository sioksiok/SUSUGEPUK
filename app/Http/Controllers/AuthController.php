<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // ✅ Email & password langsung ditentukan di sini
        $emailLogin    = 'admin@susugepuk.com';
        $passwordLogin = 'admin123';

        if (
            $request->username === $emailLogin &&
            $request->password === $passwordLogin
        ) {
            // Simpan session manual
            session(['admin_logged_in' => true, 'admin_email' => $emailLogin]);
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Email atau password salah.')->withInput();
    }

    public function logout(Request $request)
    {
        session()->forget(['admin_logged_in', 'admin_email']);
        return redirect()->route('login');
    }
}
