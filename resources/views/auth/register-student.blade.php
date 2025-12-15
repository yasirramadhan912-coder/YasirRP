@extends('layouts.register')

@section('form-content')

<div class="flex justify-end mb-4">
    <a href="{{ route('register.teacher') }}" class="text-sm font-medium text-purple-600 hover:text-purple-500 flex items-center">
        Sebagai Guru
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
        </svg>
    </a>
</div>

<h2 class="text-2xl font-bold text-gray-900">Buat Akun Kamu</h2>
<p class="text-sm text-gray-500 mb-6">Selamat datang! Silakan isi data berikut dengan benar untuk mendaftar sebagai Siswa.</p>

<form action="{{ route('register.student.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label for="nisn" class="block text-sm font-medium text-gray-700">NISN</label>
        <input type="text" id="nisn" name="nisn" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="1234XXXXXX">
    </div>

    <div>
        <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
        <input type="text" id="username" name="username" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="username">
    </div>

    <div>
    <label for="class" class="block text-sm font-medium text-gray-700">Kelas</label>
    <select id="class" name="class" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" required>
        <option value="" disabled selected>Pilih Kelas</option>
        <option value="X IPA 1">X IPA 1</option>
        <option value="X IPA 2">X IPA 2</option>
        <option value="X IPA 3">X IPA 3</option>
        <option value="XI IPA 1">XI IPA 1</option>
        <option value="XI IPA 2">XI IPA 2</option>
        <option value="XI IPA 3">XI IPA 3</option>
        <option value="XII IPA 1">XII IPA 1</option>
        <option value="XII IPA 2">XII IPA 2</option>
        <option value="XII IPA 3">XII IPA 3</option>
    </select>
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

    <div>
        <label for="whatsapp" class="block text-sm font-medium text-gray-700">Nomor Whatsapp</label>
        <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" class="w-full mt-1 p-3 bg-purple-50 rounded-md border-none focus:ring-2 focus:ring-purple-400" placeholder="+62-XXXX-XXXX">
    </div>

    <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-md font-semibold hover:bg-purple-700 transition duration-300">
        Buat Akun
    </button>
</form>

<p class="text-center text-sm text-gray-500 mt-6">
    Punya Akun? 
   <a href="{{ route('login.student') }}" class="font-medium text-purple-600 hover:text-purple-500">
    Masuk Sekarang
</a>
</p>
<p class="text-center text-xs text-gray-400 mt-2">Dengan mendaftar, Anda menyetujui Ketentuan Layanan dan Kebijakan Privasi kami.</p>
@endsection