<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Dojo Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/galeri_admin.css') }}">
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
            <a href="{{ url('/admin-dashboard') }}" class="nav-item {{ Request::is('admin-dashboard') || Request::is('admin/dashboard') ? 'active' : '' }}">
                <i class="ri-dashboard-line"></i> Dashboard
            </a>
            <a href="{{ url('/admin/anggota') }}" class="nav-item {{ Request::is('admin/anggota') ? 'active' : '' }}">
                <i class="ri-group-line"></i> Daftar Anggota
            </a>
            <a href="{{ url('/admin/galeri') }}" class="nav-item {{ Request::is('admin/galeri') ? 'active' : '' }}">
                <i class="ri-image-add-line"></i> Kelola Galeri
            </a>
            <a href="{{ url('/admin/kelola-halaman') }}" class="nav-item {{ Request::is('admin/kelola-halaman') ? 'active' : '' }}">
                <i class="ri-file-edit-line"></i> Kelola Compeny Profile
            </a>
            <a href="{{ url('/admin/profile') }}" class="nav-item {{ Request::is('admin/profile') ? 'active' : '' }}"><i class="ri-user-settings-line"></i> Profil Admin</a>

            <a href="{{ url('/') }}" class="nav-item logout" style="margin-top: 40px; color: #9B0A1A;">
                <i class="ri-logout-box-r-line"></i> Keluar
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="header-left">
                <h1>Pengelolaan Galeri</h1>
                <p>Tambah atau hapus momen berharga Dojo Tunas Muda.</p>
            </div>
        </header>

        <section class="upload-section card-box">
            <div class="card-header">
                <h2><i class="ri-upload-cloud-2-line"></i> Unggah Foto Baru</h2>
            </div>

            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ url('/admin/galeri/upload') }}" method="POST" enctype="multipart/form-data" class="upload-form">
                @csrf
                <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Judul Aktivitas</label>
                        <input type="text" name="judul" placeholder="Contoh: Ujian Kenaikan Tingkat" required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Pilih Gambar (JPG/PNG)</label>
                        <input type="file" name="file_foto" accept="image/*" required style="width: 100%; padding: 9px; border: 1px solid #d1d5db; border-radius: 6px; background-color: #fff;">
                    </div>
                </div>

                <div class="input-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Deskripsi / Penjelasan Gambar</label>
                    <textarea name="deskripsi_foto" rows="3" placeholder="Ceritakan detail momen kegiatan di foto ini..." required style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <div class="button-group" style="text-align: right;">
                    <button type="submit" class="btn-primary" style="padding: 10px 24px; cursor: pointer; border-radius: 6px;">
                        <i class="ri-upload-2-line"></i> Mulai Unggah
                    </button>
                </div>
            </form>
        </section>

        <section class="gallery-manager mt-4">
            <div class="table-header">
                <h2>Koleksi Foto Saat Ini</h2>
            </div>
            <div class="photo-grid">
                @forelse($fotos as $f)
                <div class="photo-card">
                    <div class="img-wrapper">
                        <img src="{{ asset('storage/galeri/'.$f->file_foto) }}" alt="{{ $f->judul }}">
                        <form action="{{ url('/admin/galeri/hapus/'.$f->id_foto) }}" method="POST" class="delete-overlay">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus foto ini?')" class="btn-delete">
                                <i class="ri-delete-bin-line"></i> Hapus
                            </button>
                        </form>
                    </div>
                    <div class="photo-info">
                        <h3>{{ $f->judul }}</h3>
                        @if(!empty($f->deskripsi_foto))
                            <p style="font-size: 12px; color: #6b7280; margin-top: 5px; line-height: 1.4;">{{ Str::limit($f->deskripsi_foto, 60) }}</p>
                        @endif
                        <span style="display: block; margin-top: 8px;">{{ $f->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <p>Belum ada foto dalam galeri.</p>
                </div>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>