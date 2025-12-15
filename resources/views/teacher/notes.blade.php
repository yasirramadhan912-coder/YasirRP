@extends('layouts.teacher')
@section('title', 'Beri Catatan Konseling')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Catatan Konseling</h1>

    <div class="mb-6 p-4 bg-purple-50 rounded-lg border-l-4 border-purple-500">
        <p class="text-gray-600">Siswa: <span class="font-bold text-gray-900">{{ $submission->student->username }}</span></p>
        <p class="text-gray-600">Tanggal: <span class="font-bold text-gray-900">{{ $submission->visit_date->format('d M Y') }}</span></p>
    </div>

    <form action="{{ route('teacher.submission.update_notes', $submission->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Isi Catatan / Hasil Konseling</label>
            <textarea name="notes" id="notes" rows="6" class="w-full p-4 border rounded-lg shadow-sm focus:ring-purple-500 focus:border-purple-500" placeholder="Tuliskan hasil konseling, saran, atau tindak lanjut di sini...">{{ $submission->notes }}</textarea>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('teacher.schedule') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Simpan Catatan</button>
        </div>
    </form>
</div>
@endsection