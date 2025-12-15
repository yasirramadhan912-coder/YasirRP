@extends('layouts.register') {{-- Kita pakai ulang layout registrasi --}}

@section('form-content')

<div class="flex items-center justify-center mb-6">
    <div class="inline-flex rounded-lg shadow-sm">
        <a href="{{ route('login.teacher') }}" class="px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-50">
            Guru
        </a>
        <a href="{{ route('login.student') }}" class="px-6 py-2 text-sm font-medium text-white bg-purple-600 border border-purple-600 rounded-r-lg z-10">
            Siswa
        </a>
    </div>
</div>

<h2 class="text-2xl font-bold text-gray-900 text-center">Masuk</h2>
<p class="text-sm text-gray-500 mb-6 text-center">Selamat datang kembali! Silakan masuk sebagai Siswa.</p>

<form action="{{ route('login.student.handle') }}" method="POST" class="space-y-4">
    @csrf
    
    <div>
        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" id="username" name="username" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="username" value="{{ old('username') }}">
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="password" name="password" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="********">
    </div>

    <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-md font-semibold hover:bg-purple-700 transition duration-300">
        Masuk
    </button>
</form>

<p class="text-center text-sm text-gray-500 mt-6">
    Belum Punya Akun? 
    <a href="{{ route('register.student') }}" class="font-medium text-purple-600 hover:text-purple-500">
        Buat Akun Sekarang
    </a>
</p>
@endsection