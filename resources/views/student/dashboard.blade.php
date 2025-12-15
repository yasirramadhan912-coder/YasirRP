@extends('layouts.student') {{-- Menggunakan layout siswa --}}

@section('title', 'Daftar Pengajuan Konseling')

@section('content')

    <div class="text-center mb-8">
        <div class="inline-block bg-white p-4 rounded-lg shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mt-4">Daftar pengajuan anda</h1>
    </div>

    <div class="space-y-4">
        
        @forelse ($submissions as $submission)
            <div class="bg-white p-4 rounded-lg shadow-md flex items-center space-x-6">
                <div class="text-center w-24">
                    <p class="text-sm text-gray-500">{{ $submission->visit_date->format('l') }}</p>
                    <p class="text-4xl font-bold text-purple-600">{{ $submission->visit_date->format('d') }}</p>
                    <p class="text-sm text-gray-500">{{ $submission->visit_date->format('F') }}</p>
                </div>
                
                <div class="border-l border-gray-200 h-20"></div>

                <div class="flex-shrink-0 w-40 text-sm text-gray-600 space-y-2">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $submission->visit_time }}
                    </div>
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $submission->location }}
                    </div>
                </div>

                <div class="flex-grow">
                    <h3 class="text-xl font-semibold text-gray-800">{{ $submission->student->username }}</h3>
                    <p class="text-gray-600">{{ $submission->class }}</p>
                </div>

                <div class="w-40 text-center">
                    <span class="px-3 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">
                        {{ $submission->status }}
                    </span>
                </div>
            </div>
        @empty
            <div class="text-center py-16">
                <p class="text-gray-500">Belum ada pengajuan yang anda buat</p>
            </div>
        @endforelse

    </div>

@endsection