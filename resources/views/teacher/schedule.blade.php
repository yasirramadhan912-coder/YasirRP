@extends('layouts.teacher')
@section('title', 'Jadwal Konseling Saya')

@section('content')
    <div class="text-center mb-8">
        <div class="inline-block bg-white p-4 rounded-lg shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mt-4">Jadwal Konseling</h1>
        <p class="text-gray-500">Daftar jadwal konseling yang telah Anda konfirmasi.</p>
    </div>

    <div class="space-y-6">
        @forelse ($submissionGroups as $date => $submissions)
            <div class="bg-white p-4 rounded-lg shadow-md flex items-start space-x-6">
                <div class="text-center w-24">
                    @php $visitDate = \Carbon\Carbon::parse($date); @endphp
                    <p class="text-sm text-gray-500">{{ $visitDate->format('l') }}</p>
                    <p class="text-4xl font-bold text-purple-600">{{ $visitDate->format('d') }}</p>
                    <p class="text-sm text-gray-500">{{ $visitDate->format('F') }}</p>
                </div>

                <div class="border-l border-gray-200 h-full"></div>

                <div class="flex-1 space-y-4">
                  @foreach ($submissions as $submission)
    @php
        // Cek apakah jadwal sudah lewat
        $now = \Carbon\Carbon::now();
        $endTimeString = explode(' - ', $submission->visit_time)[1] ?? '23:59'; 
        $scheduleEndTime = \Carbon\Carbon::parse($submission->visit_date->format('Y-m-d') . ' ' . $endTimeString);
        $isDone = $now->gt($scheduleEndTime);
    @endphp
    
    <div class="flex items-center space-x-4 py-4 border-b border-gray-100 last:border-b-0">
        <div class="flex-shrink-0 w-40 text-sm text-gray-600 space-y-1">
            <div class="flex items-center">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                {{ $submission->visit_time }}
            </div>
            <div class="flex items-center">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                {{ $submission->location }}
            </div>
        </div>

        <div class="flex-grow">
            <h3 class="text-lg font-semibold text-gray-800">{{ $submission->student->username }}</h3>
            <p class="text-gray-600">{{ $submission->class }}</p>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('teacher.submission.notes', $submission->id) }}" class="p-2 text-purple-500 hover:text-purple-700 hover:bg-purple-50 rounded-full transition" title="Beri Catatan">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </a>

            <a href="{{ route('teacher.submission.edit', $submission->id) }}" class="p-2 text-blue-500 hover:text-blue-700 hover:bg-blue-50 rounded-full transition" title="Edit Jadwal">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </a>
        </div>

        <div class="w-40 text-center">
            @if ($isDone)
                <span class="px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">
                    Terlaksana
                </span>
            @else
                <span class="px-3 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">
                    Belum terlaksana
                </span>
            @endif
        </div>
    </div>
@endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-16">
                <p class="text-gray-500">Anda belum memiliki jadwal konseling yang dikonfirmasi.</p>
            </div>
        @endforelse
    </div>

@endsection