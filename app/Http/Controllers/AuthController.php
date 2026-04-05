<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin() {
        return view('login');
    }

    public function processLogin(Request $request) {
        // 1. Validasi
        $request->validate([
            'username' => 'required|min:3'
        ], [
            'username.required' => 'Username tidak boleh kosong!',
        ]);

        // 2. Simpan Session
        $request->session()->put('username', $request->username);

        // 3. Redirect ke Dashboard
        return redirect('/dashboard');
    }

    public function dashboard() {
        return view('dashboard');
    }

    public function logout(Request $request) {
        $request->session()->forget('username');
        return redirect('/login');
    }
}