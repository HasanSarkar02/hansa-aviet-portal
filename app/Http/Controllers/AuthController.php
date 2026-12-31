<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('demo_logged_in')) {
            return redirect('/stations');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($data['email'] === 'demo@hansa.aero' && $data['password'] === 'demo1234') {
            session(['demo_logged_in' => true, 'demo_user' => 'Dhaka Station']);
            $request->session()->regenerate();

            return redirect('/stations');
        }

        return back()->withErrors(['email' => 'Invalid demo credentials. Use demo@hansa.aero / demo1234.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function forgot()
    {
        return view('auth.forgot');
    }
}
