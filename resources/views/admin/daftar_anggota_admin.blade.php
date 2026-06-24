<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Dojo Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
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
                <h1>Daftar Anggota Dojo</h1>
                <p>Kelola data pendaftar yang telah dikonfirmasi sebagai anggota aktif.</p>
            </div>
        </header>

        <section class="table-container" style="margin-top: 20px;">
            <div class="table-header">
                <h2>Anggota Aktif</h2>
            </div>

            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin: 0 20px 15px 20px;">
                    {{ session('success') }}
                </div>
            @endif

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Belt Level</th>
                        <th>Status</th>
                        <th>Tgl Bergabung</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $anggota)
                    <tr>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 2px;">
                                <span style="font-weight: 700; color: #1a1a1a;">{{ $anggota->pendaftaran->nama ?? 'Nama Tidak Diketahui' }}</span>
                                <span style="font-size: 12px; color: #888;">{{ $anggota->pendaftaran->email ?? 'Data Baru' }}</span>
                            </div>
                        </td>
                        
                        {{-- Bagian Warna Sabuk yang Baru --}}
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                {{-- Kotak Warna Dinamis Berdasarkan Sabuk --}}
                                @php
                                    $beltColor = '#e0e0e0'; // Default warna putih/abu
                                    if(str_contains(strtolower($anggota->sabuk), 'kuning')) $beltColor = '#FFD700';
                                    elseif(str_contains(strtolower($anggota->sabuk), 'hijau')) $beltColor = '#28a745';
                                    elseif(str_contains(strtolower($anggota->sabuk), 'biru')) $beltColor = '#007bff';
                                    elseif(str_contains(strtolower($anggota->sabuk), 'cokelat') || str_contains(strtolower($anggota->sabuk), 'coklat')) $beltColor = '#8B4513';
                                    elseif(str_contains(strtolower($anggota->sabuk), 'hitam')) $beltColor = '#212529';
                                @endphp
                                
                                <div style="width: 12px; height: 12px; border-radius: 50%; background-color: {{ $beltColor }}; border: 1px solid #999; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"></div>
                                
                                <span style="font-weight: 600; color: #333;">
                                    {{ $anggota->sabuk ?? 'Sabuk Putih' }}
                                </span>
                            </div>
                        </td>

                        <td>
                            @if($anggota->status_2 == 'Aktif')
                                <span style="background-color: #d4edda; color: #155724; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                                    <i class="ri-checkbox-circle-line"></i> AKTIF
                                </span>
                            @else
                                <span style="background-color: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                                    <i class="ri-close-circle-line"></i> TIDAK AKTIF
                                </span>
                            @endif
                        </td>
                        <td style="color: #666;">{{ $anggota->created_at ? $anggota->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                
                                {{-- Tombol Lihat Akte --}}
                                @if(!empty($anggota->pendaftaran->file_akte))
                                    <a href="{{ asset('storage/akte/' . $anggota->pendaftaran->file_akte) }}" target="_blank" title="Lihat Akte" style="background-color: #17a2b8; color: #fff; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 16px;">
                                        <i class="ri-file-text-line"></i>
                                    </a>
                                @endif

                                {{-- Tombol Edit --}}
                                <a href="{{ url('/admin/anggota/edit/' . $anggota->id_anggota) }}" title="Edit" style="background-color: #ffc107; color: #000; width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 16px;">
                                    <i class="ri-pencil-line"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ url('/admin/anggota/hapus/' . $anggota->id_pendaftaran) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus anggota ini? Seluruh data pendaftaran akan hilang.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" style="background-color: #dc3545; color: white; width: 32px; height: 32px; border-radius: 6px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 16px;">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #888;">
                            Belum ada anggota aktif.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="padding: 16px 24px; border-top: 1px solid #f0f0f0; font-size: 14px; color: #666;">
                Total Anggota Aktif: <strong>{{ $data->count() }}</strong>
            </div>
        </section>

    </main>
</body>
</html>