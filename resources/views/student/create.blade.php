@extends('layouts.student') {{-- Menggunakan layout siswa --}}

@section('title', 'Buat Pengajuan Baru')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-3xl font-bold text-gray-800 text-center mb-8">Data Pengajuan</h1>

    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
            <strong>Oops! Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('student.submission.store') }}" method="POST" class="space-y-6">
        @csrf
        
       <div>
            <label class="block text-sm font-medium text-gray-500">Data Siswa</label>
            <p class="text-lg font-semibold text-gray-900">{{ Auth::guard('student')->user()->username }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-500">Kelas</label>
            <p class="text-lg font-semibold text-gray-900">{{ Auth::guard('student')->user()->class }}</p>
        </div>

        <hr>

        <div>
            <label for="location" class="block text-lg font-medium text-purple-700">Tempat Konseling</label>
            <select id="location" name="location" onchange="updateTimeOptions()" class="mt-1 block w-full p-3 bg-gray-50 rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500" required>
                <option value="" disabled selected>Pilih Tempat</option>
                <option value="Ruang BK">Offline (Ruang BK)</option>
                <option value="Online">Online (Zoom/Google Meet)</option>
            </select>
        </div>

        <div>
            <label for="visit_date" class="block text-lg font-medium text-purple-700">Tanggal Pelaksaan Konseling</label>
            <input type="date" id="visit_date" name="visit_date" class="mt-1 block w-full p-3 bg-gray-50 rounded-md border-gray-300 shadow-sm" required>
        </div>

        <div>
            <label for="visit_time" class="block text-lg font-medium text-purple-700">Waktu</label>
            <select id="visit_time" name="visit_time" class="mt-1 block w-full p-3 bg-gray-50 rounded-md border-gray-300 shadow-sm" required>
                <option value="" disabled selected>Pilih Tempat Terlebih Dahulu</option>
                </select>
        </div>
        
        <div class="text-center pt-4">
             <button type="submit" class="w-full max-w-xs mx-auto py-3 px-6 border border-transparent rounded-full shadow-sm text-lg font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                Ajukan
            </button>
        </div>
    </form>

    <script>
    function updateTimeOptions() {
        const locationSelect = document.getElementById('location');
        const timeSelect = document.getElementById('visit_time');
        const selectedLocation = locationSelect.value;

        
        timeSelect.innerHTML = '<option value="" disabled selected>Pilih Waktu Kunjungan</option>';

        let times = [];

        if (selectedLocation === 'Ruang BK') {
        
            times = [
                '08:00 - 09:00',
                '09:00 - 10:00',
                '10:00 - 11:00',
                '11:00 - 12:00',
                '13:00 - 14:00',
                '14:00 - 15:00'
            ];
        } else if (selectedLocation === 'Online') {
            
            times = [
                '08:00 - 09:00',
                '09:00 - 10:00',
                '10:00 - 11:00',
                '11:00 - 12:00',
                '13:00 - 14:00',
                '14:00 - 15:00',
                '15:00 - 16:00',
                '16:00 - 17:00',
                '19:00 - 20:00',
                '20:00 - 21:00'
            ];
        }

        
        times.forEach(function(time) {
            const option = document.createElement('option');
            option.value = time;
            option.textContent = time;
            timeSelect.appendChild(option);
        });
    }
</script>
</div>
@endsection