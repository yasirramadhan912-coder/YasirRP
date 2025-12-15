<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- PENTING
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Menampilkan form login guru.
     */
    public function showTeacherForm(): View
    {
        return view('auth.login-teacher');
    }

    /**
     * Menangani percobaan login guru.
     */
    public function handleTeacherLogin(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Coba login menggunakan guard 'teacher'
        if (Auth::guard('teacher')->attempt($credentials)) {
            $request->session()->regenerate();
            // Jika berhasil, arahkan ke dashboard guru (nanti kita buat)
            return redirect()->route('teacher.dashboard');
        }

        // 3. Jika gagal, kembalikan ke form login
        return back()->withErrors([
            'username' => 'Username atau Password salah.',
        ])->onlyInput('username');
    }

   
    public function showStudentForm(): View
    {
        return view('auth.login-student');
    }

    public function handleStudentLogin(Request $request)
    {
        
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        
        if (Auth::guard('student')->attempt($credentials)) {
            $request->session()->regenerate();
            
            return redirect()->route('student.dashboard');
        }

       
        return back()->withErrors([
            'username' => 'Username atau Password salah.',
        ])->onlyInput('username');
    }

   
    public function logout(Request $request)
    {
        
        if (Auth::guard('teacher')->check()) {
            Auth::guard('teacher')->logout();
        } elseif (Auth::guard('student')->check()) {
            Auth::guard('student')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        
        return redirect()->route('login.teacher');
    }
}
