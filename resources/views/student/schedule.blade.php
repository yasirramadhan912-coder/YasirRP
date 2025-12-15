@extends('layouts.student') {{-- Menggunakan layout siswa --}}

@section('title', 'Jadwal Guru Konselor')

@section('content')

<div class="text-center mb-12 pt-6">
    <div class="inline-flex items-center justify-center p-5 bg-white rounded-3xl shadow-xl shadow-purple-100 mb-6 border border-purple-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-purple-600" viewBox="0 0 20 20" fill="currentColor">
            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
        </svg>
    </div>
    
    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Jadwal Guru Konselor</h1>
    <p class="text-base text-gray-500 mt-2 max-w-2xl mx-auto">
        Lihat daftar guru yang tersedia dan pantau status jadwal konseling Anda di sini.
    </p>
</div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        @forelse ($teachers as $teacher)
        <div class="bg-white p-5 rounded-xl shadow-md flex items-start space-x-4 border border-purple-50 hover:shadow-lg transition">
            
            <img src="{{ $teacher->photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($teacher->username) . '&background=8B5CF6&color=fff' }}" 
                alt="Foto {{ $teacher->username }}" 
                class="h-20 w-20 rounded-full object-cover border-2 border-purple-200">
            
            <div class="flex-1">
                <h3 class="font-bold text-lg text-gray-800 mb-1">{{ $teacher->username }}</h3>
                <p class="text-xs text-purple-600 font-semibold uppercase mb-3">Guru BK</p>
                
                <div class="space-y-1">
                    <div class="flex items-center text-sm text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $teacher->schedule_info ?? 'Belum diatur' }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $teacher->schedule_time ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-2 text-center py-8">Data guru konselor belum tersedia.</p>
        @endforelse
    </div>

<h2 class="text-2xl font-bold text-gray-800 mt-12 mb-6">Jadwal Konseling Dikonfirmasi</h2>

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
                    <svg class="h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ $submission->visit_time }}
                </div>
                <div class="flex items-center">
                    <svg class="h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $submission->location }}
                </div>
            </div>

            <div class="flex-grow">
                @if ($submission->teacher)
                    {{-- Tampilkan info guru jika datanya ada --}}
                    
                    <div class="flex items-center space-x-2">
                        <h3 class="text-xl font-semibold text-gray-800">
                             {{ $submission->teacher->username }}
                        </h3>

                        @if($submission->notes)
                            <button onclick="openNoteModal('note-modal-{{ $submission->id }}')" 
                                    class="text-xs font-bold text-purple-600 bg-purple-100 px-2 py-1 rounded-full hover:bg-purple-200 transition flex items-center"
                                    title="Lihat Catatan Guru">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                                Catatan
                            </button>

                            <div id="note-modal-{{ $submission->id }}" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 transition-opacity opacity-0">
                                <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6 transform scale-95 transition-transform">
                                    
                                    <div class="flex justify-between items-center mb-4">
                                        <h3 class="text-lg font-bold text-purple-700 flex items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Catatan Guru
                                        </h3>
                                        <button onclick="closeNoteModal('note-modal-{{ $submission->id }}')" class="text-gray-400 hover:text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-100 text-gray-700 text-sm italic">
                                        "{{ $submission->notes }}"
                                    </div>

                                    <div class="mt-6 text-center">
                                        <button onclick="closeNoteModal('note-modal-{{ $submission->id }}')" class="px-6 py-2 bg-purple-600 text-white rounded-full text-sm hover:bg-purple-700 transition">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    
                @else
                    {{-- Tampilkan ini jika data guru tidak ada (null) --}}
                    <h3 class="text-xl font-semibold text-red-500">Info Guru Tidak Tersedia</h3>
                    <p class="text-gray-600">Jadwal ini mungkin telah dibatalkan.</p>
                @endif
            </div>
            <div class="w-40 text-center">
                <span class="px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">
                    Telah dikonfirmasi
                </span>
            </div>
        </div>
    @empty
        <div class="text-center py-10">
            <p class="text-gray-500">Anda belum memiliki jadwal yang dikonfirmasi.</p>
        </div>
    @endforelse

    <script>
    function openNoteModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }
    }

    function closeNoteModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('opacity-0');
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-95');
            
        
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }
    }
</script>
</div>
@endsection