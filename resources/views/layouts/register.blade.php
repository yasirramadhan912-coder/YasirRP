@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="flex w-full max-w-5xl rounded-lg shadow-xl overflow-hidden" style="background-color: #fbf9fe;">

        <div class="hidden md:block md:w-1/2">
            <img src="{{ asset('img/login-img.png') }}" alt="Siswa dan Guru Bimbingan" class="h-full w-full object-cover">
        </div>

        <div class="w-full md:w-1/2 p-8 md:p-12">
              @if (session('success'))
        <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
            {{ session('success') }}
        </div>
    @endif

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
            @yield('form-content')

        </div>

    </div>
</div>
@endsection