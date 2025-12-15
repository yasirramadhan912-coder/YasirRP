<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TeacherDashboardController;



Route::get('/', function () {
    return redirect()->route('register.teacher');
});


Route::get('/register/teacher', [RegisterController::class, 'showTeacherForm'])
     ->name('register.teacher');


Route::get('/register/student', [RegisterController::class, 'showStudentForm'])
     ->name('register.student');

Route::post('/register/teacher', [RegisterController::class, 'storeTeacher'])
     ->name('register.teacher.store');

Route::post('/register/student', [RegisterController::class, 'storeStudent'])
     ->name('register.student.store');


Route::get('/teacher/dashboard', function () {
    
    if (!Auth::guard('teacher')->check()) {
        return redirect()->route('login.teacher');
    }
    return '<h1>Selamat Datang, Guru!</h1> <form action="/logout" method="POST"> @csrf <button type="submit">Logout</button> </form>';
})->name('teacher.dashboard');

Route::get('/student/dashboard', function () {
    
    if (!Auth::guard('student')->check()) {
        return redirect()->route('login.student');
    }
    return '<h1>Selamat Datang, Siswa!</h1> <form action="/logout" method="POST"> @csrf <button type="submit">Logout</button> </form>';
})->name('student.dashboard');


Route::get('/login/teacher', [LoginController::class, 'showTeacherForm'])
     ->name('login.teacher');
Route::post('/login/teacher', [LoginController::class, 'handleTeacherLogin'])
     ->name('login.teacher.handle');

Route::get('/login/student', [LoginController::class, 'showStudentForm'])
     ->name('login.student');
Route::post('/login/student', [LoginController::class, 'handleStudentLogin'])
     ->name('login.student.handle');


Route::post('/logout', [LoginController::class, 'logout'])
     ->name('logout');

Route::middleware(['auth:student'])->group(function () {

    
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
         ->name('student.dashboard');

    
    Route::get('/student/submission/create', [StudentDashboardController::class, 'create'])
         ->name('student.submission.create');


    Route::post('/student/submission/store', [StudentDashboardController::class, 'store'])
         ->name('student.submission.store');

    
    Route::get('/student/profile', [StudentDashboardController::class, 'profile'])
         ->name('student.profile');

      Route::get('/student/schedule', [StudentDashboardController::class, 'showSchedule'])
         ->name('student.schedule');
});

Route::middleware(['auth:teacher'])->group(function () {

    
    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])
         ->name('teacher.dashboard');

    Route::get('/teacher/schedule', [TeacherDashboardController::class, 'schedule'])
         ->name('teacher.schedule');


    Route::post('/teacher/submission/{submission}/confirm', [TeacherDashboardController::class, 'confirm'])
         ->name('teacher.submission.confirm');

    Route::post('/teacher/submission/{submission}/reject', [TeacherDashboardController::class, 'reject'])
         ->name('teacher.submission.reject');

        
    Route::get('/teacher/submission/{submission}/edit', [TeacherDashboardController::class, 'edit'])
         ->name('teacher.submission.edit');

    
    Route::put('/teacher/submission/{submission}', [TeacherDashboardController::class, 'update'])
         ->name('teacher.submission.update');

     



    Route::get('/teacher/submission/{submission}/notes', [TeacherDashboardController::class, 'editNotes'])
         ->name('teacher.submission.notes');

    
    Route::put('/teacher/submission/{submission}/notes', [TeacherDashboardController::class, 'updateNotes'])
         ->name('teacher.submission.update_notes');


        
    Route::get('/teacher/profile/edit', [TeacherDashboardController::class, 'editProfile'])
         ->name('teacher.profile.edit');

    
    Route::put('/teacher/profile/update', [TeacherDashboardController::class, 'updateProfile'])
         ->name('teacher.profile.update');



});
