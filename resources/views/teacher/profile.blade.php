@extends('layouts.teacher')
@section('title', 'Edit Profil & Jadwal')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Atur Profil & Jadwal Piket</h1>

    <form action="{{ route('teacher.profile.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-500">Nama Lengkap</label>
            <input type="text" value="{{ $teacher->username }}" disabled class="mt-1 block w-full p-3 bg-gray-100 border border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500">NIP</label>
            <input type="text" value="{{ $teacher->nip }}" disabled class="mt-1 block w-full p-3 bg-gray-100 border border-gray-300 rounded-md shadow-sm">
        </div>

        <hr class="border-gray-200">

        <div>
            <label for="schedule_info" class="block text-sm font-medium text-purple-700">Hari Piket</label>
            <input type="text" name="schedule_info" id="schedule_info" value="{{ $teacher->schedule_info }}" placeholder="Contoh: Senin - Rabu" class="mt-1 block w-full p-3 border border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
        </div>

        <div>
            <label for="schedule_time" class="block text-sm font-medium text-purple-700">Jam Operasional</label>
            <input type="text" name="schedule_time" id="schedule_time" value="{{ $teacher->schedule_time }}" placeholder="Contoh: 08:00 - 14:00" class="mt-1 block w-full p-3 border border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('teacher.dashboard') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-semibold">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection