<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function showLoginForm() { return view('auth.login'); 
        }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'role' => 'required|in:admin,staff',
    ]);

     if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
        'role' => $request->role,
    ])) {
    
        $request->session()->regenerate();

        if (Auth::user()->role === $request->role) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'You are not authorized to login as ' . $request->role,
            ]);
        }

        return $request->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('staff.dashboard');
    }

    return back()->withErrors([
        'email' => 'Invalid email or password',
    ])->onlyInput('email');
}

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}


}
