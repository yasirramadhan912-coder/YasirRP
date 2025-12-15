<?php

namespace App\Http\Controllers;

use App\Models\Submission; 
use Illuminate\Http\Request;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth; 

class StudentDashboardController extends Controller
{
    
    public function index()
    {
        
        $studentId = Auth::guard('student')->id();

        
        $submissions = Submission::where('student_id', $studentId)
                                 ->orderBy('visit_date', 'desc') 
                                 ->get();
        
        
        return view('student.dashboard', [
            'submissions' => $submissions
        ]);
    }

   
    public function create()
    {
        
        return view('student.create');
    }

   
  public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'location' => 'required|string',
            'visit_date' => 'required|date|after_or_equal:today',
            'visit_time' => 'required|string',
        ]);

        
        $student = Auth::guard('student')->user();

    
        $validatedData['student_id'] = $student->id;
        $validatedData['class'] = $student->class; 

        
        Submission::create($validatedData);

        return redirect()->route('student.dashboard')
                         ->with('success', 'Pengajuan Anda telah berhasil dikirim.');
    }

  
public function showSchedule()
{
    $studentId = Auth::guard('student')->id();

    
    $confirmedSubmissions = Submission::where('student_id', $studentId)
                                      ->where('status', 'Telah dikonfirmasi')
                                      ->with('teacher') 
                                      ->orderBy('visit_date', 'asc')
                                      ->get();

    
    $teachers = Teacher::all();

    return view('student.schedule', [
        'submissions' => $confirmedSubmissions,
        'teachers' => $teachers,
    ]);
}
  
    public function profile()
    {
    
        $student = Auth::guard('student')->user();

        return response()->json([
            'name' => $student->username, 
            'nisn' => $student->nisn,
            'class' => $student->class,
            'whatsapp' => $student->nomor_whatsapp,
        ]);
    }
}