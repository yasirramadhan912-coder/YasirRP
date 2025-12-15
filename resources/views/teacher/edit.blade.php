@extends('layouts.teacher')
@section('title', 'Edit Jadwal Konseling')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Jadwal Konseling</h1>

    <div class="mb-6 p-4 bg-purple-50 rounded-lg">
        <p class="text-gray-600">Siswa: <span class="font-bold text-purple-700">{{ $submission->student->username }}</span></p>
        <p class="text-gray-600">Kelas: <span class="font-bold text-purple-700">{{ $submission->student->class ?? '-' }}</span></p>
    </div>

    <form action="{{ route('teacher.submission.update', $submission->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700">Tanggal Konseling</label>
            <input type="date" name="visit_date" value="{{ $submission->visit_date->format('Y-m-d') }}" class="mt-1 block w-full p-3 border rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Tempat</label>
            <select name="location" id="location" onchange="updateTimeOptions()" class="mt-1 block w-full p-3 border rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                <option value="Ruang BK" {{ $submission->location == 'Ruang BK' ? 'selected' : '' }}>Offline (Ruang BK)</option>
                <option value="Online" {{ $submission->location == 'Online' ? 'selected' : '' }}>Online (Zoom/Google Meet)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Waktu</label>
            <select name="visit_time" id="visit_time" class="mt-1 block w-full p-3 border rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                <option value="{{ $submission->visit_time }}" selected>{{ $submission->visit_time }}</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <a href="{{ route('teacher.schedule') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
   
    const savedTime = "{{ $submission->visit_time }}";

    function updateTimeOptions(selectedTime = null) {
        const locationSelect = document.getElementById('location');
        const timeSelect = document.getElementById('visit_time');
        const selectedLocation = locationSelect.value;


        timeSelect.innerHTML = '';

        let times = [];

        if (selectedLocation === 'Ruang BK') {
        
            times = [
                '08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00',
                '11:00 - 12:00', '13:00 - 14:00', '14:00 - 15:00'
            ];
        } else {
        
            times = [
                '08:00 - 09:00', '09:00 - 10:00', '10:00 - 11:00',
                '11:00 - 12:00', '13:00 - 14:00', '14:00 - 15:00',
                '15:00 - 16:00', '16:00 - 17:00', '19:00 - 20:00',
                '20:00 - 21:00'
            ];
        }

        
        times.forEach(function(time) {
            const option = document.createElement('option');
            option.value = time;
            option.textContent = time;

        
            if (selectedTime && time === selectedTime) {
                option.selected = true;
            }

            timeSelect.appendChild(option);
        });
    }

    
    document.addEventListener("DOMContentLoaded", function() {
        
        updateTimeOptions(savedTime);
    });
</script>
@endsection