<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - Dojo Master</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_profile.css') }}">
</head>
<body class="admin-body">

    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('image/logo-dojo.png') }}" alt="Logo" class="admin-logo">
            <div class="logo-text">
                <span class="main-text">DOJO MASTER</span>
                <span class="sub-text">Admin Panel</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ url('/admin-dashboard') }}" class="nav-item {{ Request::is('admin-dashboard') || Request::is('admin/dashboard') ? 'active' : '' }}"><i class="ri-dashboard-line"></i> Dashboard</a>
            <a href="{{ url('/admin/anggota') }}" class="nav-item {{ Request::is('admin/anggota') ? 'active' : '' }}"><i class="ri-group-line"></i> Daftar Anggota</a>
            <a href="{{ url('/admin/kelola-halaman') }}" class="nav-item {{ Request::is('admin/kelola-halaman') ? 'active' : '' }}">
                <i class="ri-file-edit-line"></i> Kelola Compeny Profile
            </a>
            <a href="{{ url('/admin/profile') }}" class="nav-item {{ Request::is('admin/profile') ? 'active' : '' }}"><i class="ri-user-settings-line"></i> Profil Admin</a>
            <a href="{{ url('/admin/galeri') }}" class="nav-item {{ Request::is('admin/galeri') ? 'active' : '' }}"><i class="ri-image-add-line"></i> Kelola Galeri</a>
            <a href="{{ url('/') }}" class="nav-item logout" style="margin-top: 40px; color: #9B0A1A;"><i class="ri-logout-box-r-line"></i> Keluar</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="header-left">
                <h1>Pengaturan Profil</h1>
                <p>Kelola informasi pribadi dan keamanan akun admin Anda.</p>
            </div>
            
            <div class="admin-profile" style="display: flex; align-items: center; gap: 15px;">
                <div class="profile-info" style="text-align: right;">
                    {{-- Mengambil nama dari Session secara langsung --}}
                    <span class="profile-name" style="display: block; font-weight: 700; color: #1a1a1a;">{{ session('admin_profile.nama') }}</span>
                    <span class="profile-role" style="font-size: 12px; color: #666;">Master Admin</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(session('admin_profile.nama')) }}&background=9B0A1A&color=fff" alt="Profile" style="width: 45px; height: 45px; border-radius: 50%;">
            </div>
        </header>

        <section class="profile-wrapper">
            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="profile-header-top">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(session('admin_profile.nama')) }}&background=9B0A1A&color=fff" alt="Profile" class="profile-avatar">
                <div>
                    <h2 class="profile-title">{{ session('admin_profile.nama') }}</h2>
                    <span class="profile-role">Master Admin</span>
                </div>
            </div>

            <form action="{{ url('/admin/profile/update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-input" value="{{ $admin->nama ?? 'Dede Masriansyah' }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-input" value="{{ $admin->email ?? 'Masriansyahd@gmail.com' }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Username (Untuk Login)</label>
                    <input type="text" class="form-input" value="{{ $admin->username ?? 'admin_dojo' }}" disabled>
                    <span class="text-muted">Username tidak dapat diubah.</span>
                </div>

                <button type="submit" class="btn-save"><i class="ri-save-3-line"></i> Simpan Pembaruan Profil</button>
            </form>
        </section>
    </main>

</body>
</html>