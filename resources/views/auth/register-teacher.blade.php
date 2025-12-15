@extends('layouts.register')

@section('form-content')

<div class="flex justify-end mb-4">
    <a href="{{ route('register.student') }}" class="text-sm font-medium text-purple-600 hover:text-purple-500 flex items-center">
        Sebagai Siswa
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>
    </a>
</div>

<h2 class="text-2xl font-bold text-gray-900">Buat Akun Kamu</h2>
<p class="text-sm text-gray-500 mb-6">Selamat datang! Silakan isi data berikut dengan benar untuk mendaftar sebagai Guru.</p>

<form action="{{ route('register.teacher.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label for="nip" class="block text-sm font-medium text-gray-700">NIP</label>
        <input type="text" id="nip" name="nip" class="w-full mt-1 p-3 bg-purple-200 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="1234XXXXXX">
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" id="username" name="username" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="username">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" id="password" name="password" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="********">
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="********">
        </div>
    </div>

    <p class="text-xs text-gray-400">Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, dan angka</p>

    <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-md font-semibold hover:bg-purple-700 transition duration-300">
        Buat Akun
    </button>
</form>

<p class="text-center text-sm text-gray-500 mt-6">
    Punya Akun? 
   <a href="{{ route('login.teacher') }}" class="font-medium text-purple-600 hover:text-purple-500">
    Masuk Sekarang
</a>
</p>
<p class="text-center text-xs text-gray-400 mt-2">Dengan mendaftar, Anda menyetujui Ketentuan Layanan dan Kebijakan Privasi kami.</p>
@endsection