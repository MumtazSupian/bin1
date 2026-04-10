<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if (in_array($user->role, ['admin', 'petugas'])) {
                return redirect()->route('dashboard');
            }

            Auth::logout(); 
        }

        return view('auth.login');
    }

    
    public function login(Request $request)
    {
        
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            
            $request->session()->regenerate();

            $user = Auth::user();

           
            if ($user->role === 'admin') {
                return redirect()->route('dashboard'); 
            } elseif ($user->role === 'petugas') {
                return redirect()->route('dashboard'); 
            }

           
            Auth::logout();
            return redirect()->route('login')->with('error', 'Role tidak valid');
        }

        return back()->withInput()->with('error', 'Email atau password salah');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
