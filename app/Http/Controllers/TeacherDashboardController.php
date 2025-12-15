<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; 

class TeacherDashboardController extends Controller
{
    
    public function index()
    {
        
        $submissions = Submission::where('status', 'Menunggu Konfirmasi')
                                 ->with('student') 
                                 ->orderBy('created_at', 'asc') 
                                 ->get();

        return view('teacher.dashboard', ['submissions' => $submissions]);
    }


    public function schedule()
    {
        $teacherId = Auth::guard('teacher')->id();

        
        $confirmedSubmissions = Submission::where('teacher_id', $teacherId)
                                          ->where('status', 'Telah dikonfirmasi')
                                          ->with('student')
                                          ->orderBy('visit_date', 'asc')
                                          ->get()
                                          ->groupBy(function($item) {
                                            
                                              return $item->visit_date->format('Y-m-d');
                                          });

        return view('teacher.schedule', [
            'submissionGroups' => $confirmedSubmissions
        ]);
    }

    
    public function confirm(Submission $submission)
    {
        $teacherId = Auth::guard('teacher')->id();


        $submission->update([
            'status' => 'Telah dikonfirmasi',
            'teacher_id' => $teacherId 
        ]);

        return redirect()->route('teacher.dashboard')->with('success', 'Pengajuan berhasil dikonfirmasi.');
    }
  
     
    public function reject(Submission $submission)
    {
        $teacherId = Auth::guard('teacher')->id();

        
        $submission->update([
            'status' => 'Ditolak', 
            'teacher_id' => $teacherId
        ]);

        return redirect()->route('teacher.dashboard')->with('success', 'Pengajuan telah ditolak.');
    }

    
    public function edit(Submission $submission)
    {
        return view('teacher.edit', compact('submission'));
    }

    public function update(Request $request, Submission $submission)
    {
        $request->validate([
            'visit_date' => 'required|date',
            'visit_time' => 'required|string',
            'location'   => 'required|string',
        ]);

        $submission->update([
            'visit_date' => $request->visit_date,
            'visit_time' => $request->visit_time,
            'location'   => $request->location,
        ]);

        return redirect()->route('teacher.dashboard')
                         ->with('success', 'Jadwal konseling berhasil diperbarui.');
    }

    
    public function editNotes(Submission $submission)
    {
        return view('teacher.notes', compact('submission'));
    }

   
    public function updateNotes(Request $request, Submission $submission)
    {
        $request->validate([
            'notes' => 'required|string',
        ]);

        $submission->update([
            'notes' => $request->notes,
        ]);

        return redirect()->route('teacher.schedule')
                         ->with('success', 'Catatan untuk siswa berhasil disimpan.');
    }

   
    public function editProfile()
    {
        $teacher = Auth::guard('teacher')->user();
        return view('teacher.profile', compact('teacher'));
    }

  
    public function updateProfile(Request $request)
    {
        $teacher = Auth::guard('teacher')->user();

        $request->validate([
            'schedule_info' => 'nullable|string|max:100', 
            'schedule_time' => 'nullable|string|max:100', 
        ]);

        $teacher->update([
            'schedule_info' => $request->schedule_info,
            'schedule_time' => $request->schedule_time,
        ]);

        return redirect()->route('teacher.dashboard')
                         ->with('success', 'Profil dan Jadwal Piket berhasil diperbarui.');
    }
}
