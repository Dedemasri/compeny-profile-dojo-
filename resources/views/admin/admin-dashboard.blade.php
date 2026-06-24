<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Dojo Tunas Muda Maharta</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* Tambahan style kecil untuk tombol aksi */
        .action-buttons { display: flex; gap: 8px; }
        .btn-action { width: 32px; height: 32px; border-radius: 6px; border: none; color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; text-decoration: none; font-size: 16px;}
        .btn-action.approve { background-color: #28a745; }
        .btn-action.approve:hover { background-color: #218838; }
        .text-done { color: #28a745; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 5px;}
    </style>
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
        <header class="top-header">
            <div class="header-left">
                <h1>Halo, {{ session('admin_profile.nama', 'Admin Maharta') }}</h1>
                <p>Pantau semua aktivitas dojo hari ini.</p>
            </div>
            <div class="admin-profile">
                <div class="profile-info">
                    <span class="profile-name">{{ session('admin_profile.nama', 'Admin Maharta') }}</span>
                    <span class="profile-role">Master Admin</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(session('admin_profile.nama', 'Admin Maharta')) }}&background=9B0A1A&color=fff" alt="Profile" class="avatar">
            </div>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon red"><i class="ri-user-follow-line"></i></div>
                <div class="stat-data">
                    <span class="stat-label">Total Pendaftar</span>
                    <span class="stat-value">{{ $stats['total_pendaftar'] ?? 0 }}</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="ri-time-line"></i></div>
                <div class="stat-data">
                    <span class="stat-label">Perlu Verifikasi</span>
                    <span class="stat-value">{{ $stats['perlu_verifikasi'] ?? 0 }}</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="ri-team-line"></i></div>
                <div class="stat-data">
                    <span class="stat-label">Anggota Aktif</span>
                    <span class="stat-value">{{ $stats['total_anggota'] ?? 0 }}</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="ri-image-add-line"></i></div>
                <div class="stat-data">
                    <span class="stat-label">Total Galeri</span>
                    <span class="stat-value">{{ \App\Models\Foto::count() }}</span>
                </div>
            </div>
        </section>

        <section class="table-container">
            <div class="table-header">
                <h2>Verifikasi Pembayaran Terbaru</h2>
                <button class="btn-refresh" onclick="window.location.reload();"><i class="ri-refresh-line"></i> Refresh Data</button>
            </div>

            {{-- Pesan Notifikasi Sukses --}}
            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID Pendaftaran</th>
                        <th>Nama Pendaftar</th>
                        <th>Tgl Bayar</th>
                        <th>Bukti Transfer</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaran as $bayar)
                    <tr>
                        {{-- Menggunakan nama kolom yang benar: id_pendaftaran --}}
                        <td>#DOJO-{{ $bayar->id_pendaftaran ?? $bayar->id_pembayaran }}</td>
                        
                        {{-- Mengambil nama pendaftar --}}
                        <td>{{ $bayar->pendaftaran->nama ?? $bayar->pendaftaran->nama_pendaftar ?? 'Anonim' }}</td>
                        
                        <td>{{ $bayar->created_at ? $bayar->created_at->format('d M Y') : '-' }}</td>
                        
                        <td>
                            {{-- PERBAIKAN: Menggunakan kolom bukti_bayar sesuai phpMyAdmin --}}
                            @if($bayar->bukti_bayar)
                                <a href="{{ asset('storage/bukti_bayar/' . $bayar->bukti_bayar) }}" target="_blank" class="view-link" style="color: #9B0A1A; font-weight: 600; text-decoration: underline;">Lihat Gambar</a>
                            @else
                                <span style="color: #888;">Tidak ada bukti</span>
                            @endif
                        </td>
                        
                        <td>
                            @if($bayar->status == 'Dikonfirmasi')
                                <span class="status-badge success" style="background: #d4edda; color: #155724; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">Dikonfirmasi</span>
                            @else
                                <span class="status-badge waiting" style="background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">Menunggu</span>
                            @endif
                        </td>
                        
                        <td>
                            @if($bayar->status != 'Dikonfirmasi')
                                <div class="action-buttons">
                                    {{-- PERBAIKAN: Menggunakan id_pembayaran untuk link konfirmasi --}}
                                    <a href="{{ url('/admin/pembayaran/konfirmasi/' . $bayar->id_pembayaran) }}" class="btn-action approve" title="Setujui Pembayaran" onclick="return confirm('Yakin ingin mengonfirmasi pembayaran ini? Anggota akan otomatis masuk ke Daftar Anggota Aktif.')">
                                        <i class="ri-check-line"></i>
                                    </a>
                                </div>
                            @else
                                <span class="text-done"><i class="ri-check-double-line"></i> Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #888;">Belum ada data pembayaran terbaru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>