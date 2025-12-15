<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showTeacherForm(): View
    {
        return view('auth.register-teacher');
    }

    public function showStudentForm(): View
    {
        return view('auth.register-student');
    }

   
    public function storeTeacher(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|unique:teachers,nip',
            'username' => 'required|string|unique:teachers,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        
        $teacher = Teacher::create([
            'nip' => $request->nip,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        
        Auth::guard('teacher')->login($teacher);

        
        return redirect()->route('teacher.dashboard');
    }

    
    public function storeStudent(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|unique:students,nisn',
            'username' => 'required|string|unique:students,username',
            'class' => 'required|string',
            'nomor_whatsapp' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

    
        $student = Student::create([
            'nisn' => $request->nisn,
            'username' => $request->username,
            'class' => $request->class, 
            'nomor_whatsapp' => $request->nomor_whatsapp,
            'password' => Hash::make($request->password),
        ]);

        
        Auth::guard('student')->login($student);

    
        return redirect()->route('student.dashboard');
    }
}
