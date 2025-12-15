import './bootstrap';

/*
|--------------------------------------------------------------------------
| Logika untuk Pop-up Dashboard Siswa
|--------------------------------------------------------------------------
*/

// Menjalankan kode hanya setelah halaman selesai dimuat
document.addEventListener("DOMContentLoaded", function () {

    /*
    |--------------------------------------------------
    | Fitur 1: Pop-up Sukses Pengajuan
    |--------------------------------------------------
    */
    const successPopup = document.getElementById('success-popup');
    const successCard = document.getElementById('success-popup-card');
    const closeSuccessBtn = document.getElementById('close-success-popup');

    // Fungsi untuk menampilkan pop-up sukses
    function showSuccessPopup() {
        if (successPopup && successCard) {
            successPopup.classList.remove('hidden'); // Tampilkan latar belakang
            // Beri sedikit waktu agar transisi terlihat
            setTimeout(() => {
                successPopup.classList.add('opacity-100');
                successCard.classList.remove('scale-95', 'opacity-0');
                successCard.classList.add('scale-100', 'opacity-100');
            }, 50); // 50 milidetik
        }
    }

    // Fungsi untuk menyembunyikan pop-up sukses
    function hideSuccessPopup() {
        if (successPopup && successCard) {
            successCard.classList.add('scale-95', 'opacity-0');
            successPopup.classList.remove('opacity-100');
            // Tunggu transisi selesai sebelum disembunyikan
            setTimeout(() => {
                successPopup.classList.add('hidden');
            }, 300); // 300 milidetik
        }
    }

    // Jika pop-up sukses ada di halaman (karena ada session 'success'),
    // tampilkan otomatis.
    if (successPopup) {
        showSuccessPopup();
    }

    // Tambahkan event listener untuk tombol tutup
    if (closeSuccessBtn) {
        closeSuccessBtn.addEventListener('click', hideSuccessPopup);
    }
    
    // Tutup juga jika klik di luar area pop-up
    if (successPopup) {
        successPopup.addEventListener('click', function(event) {
            if (event.target === successPopup) {
                hideSuccessPopup();
            }
        });
    }


    /*
    |--------------------------------------------------
    | Fitur 2: Pop-up Profil Siswa
    |--------------------------------------------------
    */
    const profileButton = document.getElementById('profile-button');
    const profilePopup = document.getElementById('profile-popup');
    const profileCard = document.getElementById('profile-popup-card');
    const closeProfileBtn = document.getElementById('close-profile-popup');

    // Element untuk data profil
    const profileName = document.getElementById('profile-name');
    const profileNisn = document.getElementById('profile-nisn');
    const profileWhatsapp = document.getElementById('profile-whatsapp');
    
    let isProfileDataFetched = false; // Tandai apakah data sudah diambil

    // Fungsi untuk menampilkan pop-up profil
    function showProfilePopup() {
        if (profilePopup && profileCard) {
            profilePopup.classList.remove('hidden');
            setTimeout(() => {
                profilePopup.classList.add('opacity-100');
                profileCard.classList.remove('scale-95', 'opacity-0');
                profileCard.classList.add('scale-100', 'opacity-100');
            }, 50);

            // Ambil data profil HANYA jika belum pernah diambil
            if (!isProfileDataFetched) {
                // Ambil data dari server (rute '/student/profile' yang kita buat)
                fetch('/student/profile')
                    .then(response => response.json())
                    .then(data => {
                        // Isi data ke HTML
                        profileName.textContent = data.name;
                        profileNisn.textContent = data.nisn;
                        profileWhatsapp.textContent = data.whatsapp;
                        isProfileDataFetched = true; // Tandai sudah diambil
                    })
                    .catch(error => {
                        console.error('Error fetching profile:', error);
                        profileName.textContent = "Gagal memuat data";
                    });
            }
        }
    }
    
    // Fungsi untuk menyembunyikan pop-up profil
    function hideProfilePopup() {
         if (profilePopup && profileCard) {
            profileCard.classList.add('scale-95', 'opacity-0');
            profilePopup.classList.remove('opacity-100');
            setTimeout(() => {
                profilePopup.classList.add('hidden');
            }, 300);
        }
    }

    // Tambahkan event listener untuk tombol profil di navbar
    if (profileButton) {
        profileButton.addEventListener('click', function(event) {
            event.preventDefault(); // Mencegah link berpindah halaman
            showProfilePopup();
        });
    }

    // Tambahkan event listener untuk tombol tutup
    if (closeProfileBtn) {
        closeProfileBtn.addEventListener('click', hideProfilePopup);
    }
    
    // Tutup juga jika klik di luar area pop-up
    if (profilePopup) {
        profilePopup.addEventListener('click', function(event) {
            if (event.target === profilePopup) {
                hideProfilePopup();
            }
        });
    }


    /*
    |--------------------------------------------------
    | Fitur 3: Pop-up Loading Saat Submit
    |--------------------------------------------------
    */
    const submissionForm = document.getElementById('submit-submission-button');
    const loadingPopup = document.getElementById('loading-popup');

    if (submissionForm && loadingPopup) {
        // 'submit' didengarkan di form-nya, bukan di tombolnya
        submissionForm.closest('form').addEventListener('submit', function() {
            // Tampilkan pop-up loading
            loadingPopup.classList.remove('hidden');
            loadingPopup.classList.add('opacity-100');
        });
    }

});
