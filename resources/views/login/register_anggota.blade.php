<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Buat Akun Baru - Dojo Tunas Muda</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <!-- Memanggil Font Icon Material Symbols untuk Icon Mata -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <!-- Memanggil CSS -->
    <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login_anggota.css') }}">
</head>
<body class="dojo-body">
    
    <div class="split-login-container">
        
        <!-- SISI KIRI -->
        <div class="login-left">
            <img src="{{ asset('image/logo-dojo.png') }}" alt="Logo Dojo" class="left-logo">
        </div>

        <!-- SISI KANAN -->
        <div class="login-right">
            <div class="login-form-container">
                <h2 class="login-title">Daftar <span style="color: #910A17;">Akun</span></h2>
                <p class="login-subtitle">Bergabunglah dengan Portal Dojo Tunas Muda.</p>

                @if(session('error'))
                    <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.85rem;">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Tambahkan ID formRegister dan novalidate -->
                <form id="formRegister" action="{{ url('/proses-register-anggota') }}" method="POST" novalidate>
                    @csrf
                    
                    <div class="login-form-group">
                        <label class="input-label" for="nama">Nama Lengkap</label>
                        <input class="input-field" id="nama" name="name" type="text" placeholder="Masukkan nama lengkap Anda" required />
                    </div>

                    <div class="login-form-group">
                        <label class="input-label" for="email">Email</label>
                        <input class="input-field" id="email" name="email" type="email" placeholder="Masukkan email Anda" required />
                    </div>
                    
                    <div class="login-form-group">
                        <label class="input-label" for="password">Password</label>
                        <div style="position: relative;">
                            <input class="input-field" id="password" name="password" type="password" placeholder="Buat password baru" required style="padding-right: 45px; width: 100%; box-sizing: border-box;" />
                            <span class="material-symbols-outlined" onclick="togglePassword('password', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6b7280; user-select: none;">
                                visibility_off
                            </span>
                        </div>
                    </div>

                    <div style="margin-top: 2rem;">
                        <button class="btn-submit w-full justify-center" type="submit" style="width: 100%; justify-content: center;">
                            BUAT AKUN SEKARANG
                            <svg style="width: 1rem; height: 1rem; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </div>
                </form>

                <div style="margin-top: 2rem; font-size: 0.85rem; color: #6b7280; text-align: left;">
                    <p>Sudah punya akun? <a href="{{ url('/login-anggota') }}" style="color: #910A17; font-weight: 700; text-decoration: none;">Masuk di sini</a></p>
                    <p style="margin-top: 10px;"><a href="{{ url('/') }}" style="color: #4b5563; text-decoration: underline;">Kembali ke Beranda</a></p>
                </div>
            </div>
        </div>

    </div>

    <!-- Panggil Library SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Script untuk Toggle Password & Validasi Form -->
    <script>
        // Fungsi Lihat/Sembunyikan Password
        function togglePassword(inputId, iconElement) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                iconElement.textContent = "visibility"; 
            } else {
                input.type = "password";
                iconElement.textContent = "visibility_off"; 
            }
        }

        // Fungsi Validasi Form Saat Disubmit
        document.getElementById('formRegister').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value.trim();

            if (!nama || !email || !password) {
                e.preventDefault(); // Mencegah form terkirim
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap!',
                    text: 'Mohon isi semua kolom (Nama, Email, dan Password) sebelum membuat akun.',
                    confirmButtonColor: '#910A17',
                    confirmButtonText: 'Baik, Mengerti'
                });
            }
        });
    </script>
</body>
</html>