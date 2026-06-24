<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Dojo Tunas Muda Maharta</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="admin-login-body">

    <div class="login-container">
        <h1 class="dojo-title">DOJO TUNAS MUDA MAHARTA</h1>

        <div class="login-card">
            <div class="card-header">
                <h2>Masuk Admin</h2>
                <p>Silakan masukkan identitas Dojo Anda.</p>
                
                @if(session('error'))
                    <p style="color: #9B0A1A; font-weight: bold; margin-top: 10px;">{{ session('error') }}</p>
                @endif
            </div>

            <form action="{{ url('/proses-login-admin') }}" method="POST" class="login-form">
                @csrf <div class="form-group">
                    <label for="nama-admin">NAMA ADMIN</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <input type="text" id="nama-admin" name="username" placeholder="Masukkan Nama Anggota" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kata-sandi">KATA SANDI</label>
                    <div class="input-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <input type="password" id="kata-sandi" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">Masuk ke Dojo</button>
            </form>
        </div>
    </div>

</body>
</html>