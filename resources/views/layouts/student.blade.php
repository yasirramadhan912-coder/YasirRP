<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Siswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
</head>
<body class="bg-purple-50" style="background: linear-gradient(to bottom, #f3e8ff, #faf5ff);">

    <nav class="w-full max-w-4xl mx-auto p-4 flex justify-between items-center text-gray-700">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
        </form>
<div class="flex-1 flex justify-center">
    <div class="bg-white rounded-full shadow-md flex space-x-2 p-1">
        
        <a href="{{ route('student.dashboard') }}" 
           class="px-8 py-2 text-sm font-medium rounded-full transition-all duration-200 
           {{ request()->routeIs('student.dashboard') ? 'text-purple-700 bg-purple-100 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
           Daftar Pengajuan
        </a>

        <a href="{{ route('student.schedule') }}" 
           class="px-8 py-2 text-sm font-medium rounded-full transition-all duration-200 
           {{ request()->routeIs('student.schedule') ? 'text-purple-700 bg-purple-100 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}">
           Jadwal Guru Konselor
        </a>

    </div>
</div>
<a href="#" id="student-profile-btn" class="flex items-center justify-center p-2 ml-4 text-gray-500 hover:text-purple-600 hover:bg-purple-100 rounded-full transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-purple-500">
    <div class="relative w-10 h-10 overflow-hidden bg-gray-100 rounded-full border border-gray-200">
        <svg class="absolute w-12 h-12 text-gray-400 -left-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
        </svg>
    </div>
    <span class="ml-2 text-sm font-medium text-gray-700 hidden md:block">
        {{ Auth::guard('student')->user()->username }}
    </span>
</a>
    </nav>

    <main class="w-full max-w-4xl mx-auto p-4 mt-8">
        @yield('content')
    </main>

    <a href="{{ route('student.submission.create') }}" class="fixed bottom-10 right-10 z-20">
        <div class="px-4 py-2 bg-white rounded-full shadow-lg text-sm font-medium text-gray-700 flex items-center">
            Buat Pengajuan
            <span class="ml-2 w-10 h-10 bg-purple-600 text-white rounded-full flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </span>
        </div>
    </a>

    @vite('resources/js/app.js') 

    <div id="student-profile-popup" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 transition-opacity opacity-0">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-8 m-4 relative transform transition-all scale-95" id="student-profile-card">
            
            <button class="absolute top-4 right-4 text-gray-400 hover:text-gray-600" id="close-student-profile">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="text-center">
                <div class="mx-auto mb-4 w-24 h-24 rounded-full bg-purple-100 flex items-center justify-center border-4 border-purple-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                         <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>

                <h3 class="text-2xl font-bold text-gray-800">{{ Auth::guard('student')->user()->username }}</h3>
                <p class="text-sm text-purple-600 font-semibold mb-4">Siswa</p>

                <div class="text-left bg-purple-50 p-4 rounded-lg space-y-3 text-sm">
                    <div class="flex justify-between border-b border-purple-100 pb-2">
                        <span class="text-gray-500">NISN:</span>
                        <span class="font-medium text-gray-800">{{ Auth::guard('student')->user()->nisn }}</span>
                    </div>
                    <div class="flex justify-between border-b border-purple-100 pb-2">
        <span class="text-gray-500">Kelas:</span>
        <span class="font-medium text-gray-800" id="profile-class">...</span>
    </div>
                    <div class="flex justify-between pt-1">
                        <span class="text-gray-500">No. WhatsApp:</span>
                        <span class="font-medium text-gray-800">{{ Auth::guard('student')->user()->nomor_whatsapp ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <script>
        document.addEventListener('DOMContentLoaded', function() {
           
            const profileBtn = document.getElementById('student-profile-btn'); 
            const popup = document.getElementById('student-profile-popup');
            const closeBtn = document.getElementById('close-student-profile');
            const card = document.getElementById('student-profile-card');
               
            const profileNisn = document.getElementById('profile-nisn');
            const profileClass = document.getElementById('profile-class'); // Elemen Kelas
            const profileWhatsapp = document.getElementById('profile-whatsapp');

            
            if (profileBtn) {
                profileBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                
                    fetch('/student/profile')
                        .then(response => response.json())
                        .then(data => {
                            if(profileNisn) profileNisn.textContent = data.nisn;
                            if(profileClass) profileClass.textContent = data.class; 
                            if(profileWhatsapp) profileWhatsapp.textContent = data.whatsapp;
                            
                            
                            if(popup) {
                                popup.classList.remove('hidden');
                                setTimeout(() => {
                                    popup.classList.remove('opacity-0');
                                    card.classList.remove('scale-95');
                                    card.classList.add('scale-100');
                                }, 10);
                            }
                        })
                        .catch(error => {
                            console.error('Error mengambil data profil:', error);
                        
                            if(popup) {
                                popup.classList.remove('hidden');
                                popup.classList.remove('opacity-0');
                            }
                        });
                });
            }

            
            function closePopup() {
                if(popup) {
                    popup.classList.add('opacity-0');
                    card.classList.remove('scale-100');
                    card.classList.add('scale-95');
                    setTimeout(() => {
                        popup.classList.add('hidden');
                    }, 300);
                }
            }

        
            if (closeBtn) {
                closeBtn.addEventListener('click', closePopup);
            }

            
            if(popup) {
                popup.addEventListener('click', function(e) {
                    if (e.target === popup) {
                        closePopup();
                    }
                });
            }
        });
    </script>
    @vite('resources/js/app.js') 
</body>
</html>