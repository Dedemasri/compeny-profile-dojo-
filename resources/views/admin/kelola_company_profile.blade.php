<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil Web - Admin Dojo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kelola_company_profile.css') }}">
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
            <a href="{{ url('/admin-dashboard') }}" class="nav-item">
                <i class="ri-dashboard-line"></i> Dashboard
            </a>
            <a href="{{ url('/admin/anggota') }}" class="nav-item">
                <i class="ri-group-line"></i> Daftar Anggota
            </a>
            <a href="{{ url('/admin/kelola-halaman') }}" class="nav-item active">
                <i class="ri-file-edit-line"></i> Kelola Profil Web
            </a>
            <a href="{{ url('/admin/profile') }}" class="nav-item">
                <i class="ri-user-settings-line"></i> Profil Admin
            </a>
            <a href="{{ url('/admin/galeri') }}" class="nav-item">
                <i class="ri-image-add-line"></i> Kelola Galeri
            </a>
            
            <a href="{{ url('/') }}" class="nav-item logout" style="margin-top: 40px; color: #9B0A1A;">
                <i class="ri-logout-box-r-line"></i> Keluar
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="header-left">
                <h1>Kelola Profil Website</h1>
                <p>Ubah teks dan gambar yang tampil di halaman depan pengunjung.</p>
            </div>
            <div class="admin-profile">
                <div class="profile-info">
                    <span class="profile-name">{{ session('admin_profile.nama', 'Admin Maharta') }}</span>
                    <span class="profile-role">Master Admin</span>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin&background=9B0A1A&color=fff" alt="Profile" class="avatar">
            </div>
        </header>

        <section style="padding-top: 20px;">
            @if(session('success'))
                <div style="background-color: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="ri-checkbox-circle-line"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ url('/admin/kelola-halaman/simpan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="content-card">
                    <h2 class="section-title"><i class="ri-home-smile-line" style="color:#9B0A1A;"></i> Pengaturan Beranda (Hero Section)</h2>
                    
                    <div class="form-group">
                        <label class="form-label">Teks Sub-judul (Contoh: Tradisi & Disiplin)</label>
                        <input type="text" name="hero_subtitle" class="form-control" value="{{ $profil->hero_subtitle ?? 'Tradisi & Disiplin' }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi Utama Beranda</label>
                        <textarea name="hero_desc" class="form-control" required>{{ $profil->hero_desc ?? 'Membangun karakter tangguh melalui seni bela diri Karate. Kami menggabungkan disiplin tradisional dengan pendekatan modern.' }}</textarea>
                    </div>
                </div>

                <div class="content-card">
                    <h2 class="section-title"><i class="ri-information-line" style="color:#9B0A1A;"></i> Pengaturan Tentang Kami</h2>
                    
                    <div class="form-group">
                        <label class="form-label">Deskripsi Tentang Kami</label>
                        <textarea name="about_desc" class="form-control" required>{{ $profil->about_desc ?? 'Sejak didirikan, Dojo Tunas Muda telah menjadi tempat perlindungan bagi mereka yang mencari keunggulan. Kami menanamkan nilai-nilai Bushido.' }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ganti Gambar 'Tentang Kami'</label>
                        <div class="file-upload-wrapper">
                            <img src="{{ asset('image/gelut.jpg') }}" alt="Current Image" class="current-image">
                            <input type="file" name="about_image" class="form-control" accept="image/*">
                        </div>
                        <small style="color: #6b7280; margin-top: 5px; display: block;">Biarkan kosong jika tidak ingin mengganti gambar saat ini.</small>
                    </div>
                </div>

                <div class="content-card">
                    <h2 class="section-title"><i class="ri-bar-chart-box-line" style="color:#9B0A1A;"></i> Angka Statistik (Tentang Kami)</h2>
                    
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Jumlah Murid Aktif</label>
                            <input type="number" name="stat_murid" class="form-control" value="{{ $profil->stat_murid ?? 500 }}">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Jumlah Sabuk Hitam</label>
                            <input type="number" name="stat_sabuk" class="form-control" value="{{ $profil->stat_sabuk ?? 12 }}">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Tahun Pengalaman</label>
                            <input type="number" name="stat_tahun" class="form-control" value="{{ $profil->stat_tahun ?? 25 }}">
                        </div>
                    </div>
                </div>

                <div style="text-align: right; margin-bottom: 40px;">
                    <button type="submit" class="btn-save">
                        <i class="ri-save-3-line"></i> Simpan Profil Dojo
                    </button>
                </div>
            </form>

            <hr style="border: 0; height: 1px; background: #e5e7eb; margin: 30px 0 40px 0;">

            <!-- ============================================== -->
            <!-- BAGIAN PELATIH: TAMBAH, EDIT, DAN HAPUS -->
            <!-- ============================================== -->
            <div class="content-card">
                <h2 class="section-title"><i class="ri-user-star-line" style="color:#9B0A1A;"></i> Tambah & Kelola Data Pelatih</h2>
                
                <!-- Form Tambah Pelatih -->
                <form action="{{ url('/admin/pelatih/simpan') }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 40px;">
                    @csrf
                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Nama Pelatih Baru</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pelatih..." required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label class="form-label">Upload Foto Pelatih</label>
                            <input type="file" name="foto_pelatih" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <button type="submit" class="btn-save" style="padding: 10px 20px; font-size: 14px; background-color: #111827;">
                            <i class="ri-add-line"></i> Tambah Pelatih
                        </button>
                    </div>
                </form>

                <!-- Daftar Pelatih Saat Ini (Bisa Edit & Hapus) -->
                <div style="padding-top: 20px; border-top: 2px dashed #e5e7eb;">
                    <h3 style="font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; color: #111827;">Daftar Pelatih Saat Ini</h3>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px;">
                        @isset($pelatihs)
                            @forelse($pelatihs as $p)
                                <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 15px; background: #f9fafb; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                    <!-- Gambar Pelatih -->
                                    <img src="{{ asset('image/' . $p->foto_pelatih) }}" alt="{{ $p->nama }}" style="width: 100%; height: 180px; object-fit: cover; border-radius: 6px; margin-bottom: 15px; border: 1px solid #e5e7eb;">
                                    
                                    <!-- FORM EDIT -->
                                    <form action="{{ url('/admin/pelatih/update/'.$p->id_pelatih) }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 10px;">
                                        @csrf
                                        <label style="font-size: 12px; font-weight: bold; color: #4b5563; display: block; margin-bottom: 5px;">Edit Nama Pelatih</label>
                                        <input type="text" name="nama" value="{{ $p->nama }}" class="form-control" style="margin-bottom: 10px; padding: 8px; width: 100%; font-size: 13px;" required>
                                        
                                        <label style="font-size: 12px; font-weight: bold; color: #4b5563; display: block; margin-bottom: 5px;">Ganti Foto (Opsional)</label>
                                        <input type="file" name="foto_pelatih" accept="image/*" style="margin-bottom: 12px; font-size: 12px; width: 100%;">
                                        
                                        <button type="submit" style="background: #111827; color: white; padding: 8px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 13px; font-weight: 600; transition: 0.2s;">
                                            <i class="ri-refresh-line"></i> Update Pelatih
                                        </button>
                                    </form>

                                    <!-- FORM HAPUS -->
                                    <form action="{{ url('/admin/pelatih/hapus/'.$p->id_pelatih) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pelatih ini?')" style="background: white; border: 1px solid #9B0A1A; color: #9B0A1A; padding: 8px; border-radius: 4px; cursor: pointer; width: 100%; font-size: 13px; font-weight: 600; transition: 0.2s;">
                                            <i class="ri-delete-bin-line"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <p style="color: #6b7280; font-style: italic; width: 100%; grid-column: 1/-1;">Belum ada pelatih yang terdaftar.</p>
                            @endforelse
                        @else
                            <p style="color: #9B0A1A; font-style: italic; width: 100%; grid-column: 1/-1;">Variabel $pelatihs belum dikirim dari Controller. Pastikan Langkah 2 di atas sudah dijalankan ya!</p>
                        @endisset
                    </div>
                </div>
            </div>

            <!-- ============================================== -->
            <!-- PENGATURAN JADWAL KELAS -->
            <!-- ============================================== -->
            <div class="content-card">
                <h2 class="section-title"><i class="ri-calendar-event-line" style="color:#9B0A1A;"></i> Pengaturan Jadwal Kelas</h2>
                <form action="{{ url('/admin/kelas/update-default') }}" method="POST">
                    @csrf
                    
                    <div style="background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 20px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 15px;">Jadwal Kelas Reguler</h3>
                        
                        <div style="display: flex; gap: 15px; margin-bottom: 10px;">
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 1 (Sesi 1)</label>
                                <select name="hari_reg_1_a" class="form-control" style="font-size: 13px;" required>
                                    <option value="" @if(empty($parsedReguler['hari_1_a'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedReguler['hari_1_a'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedReguler['hari_1_a'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedReguler['hari_1_a'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedReguler['hari_1_a'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedReguler['hari_1_a'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedReguler['hari_1_a'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedReguler['hari_1_a'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 2 (Opsional)</label>
                                <select name="hari_reg_1_b" class="form-control" style="font-size: 13px;">
                                    <option value="" @if(empty($parsedReguler['hari_1_b'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedReguler['hari_1_b'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedReguler['hari_1_b'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedReguler['hari_1_b'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedReguler['hari_1_b'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedReguler['hari_1_b'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedReguler['hari_1_b'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedReguler['hari_1_b'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Mulai (Stepper)</label>
                                <input type="time" name="jam_mulai_reg_1" class="form-control" value="{{ $parsedReguler['jam_mulai_1'] }}" required>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Selesai</label>
                                <input type="text" name="jam_selesai_reg_1" class="form-control" value="{{ $parsedReguler['jam_selesai_1'] }}" required>
                            </div>
                        </div>

                        <div style="display: flex; gap: 15px;">
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 1 (Sesi 2)</label>
                                <select name="hari_reg_2_a" class="form-control" style="font-size: 13px;" required>
                                   <option value="" @if(empty($parsedReguler['hari_2_a'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedReguler['hari_2_a'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedReguler['hari_2_a'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedReguler['hari_2_a'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedReguler['hari_2_a'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedReguler['hari_2_a'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedReguler['hari_2_a'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedReguler['hari_2_a'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 2 (Opsional)</label>
                                <select name="hari_reg_2_b" class="form-control" style="font-size: 13px;">
                                    <option value="" @if(empty($parsedReguler['hari_2_b'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedReguler['hari_2_b'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedReguler['hari_2_b'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedReguler['hari_2_b'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedReguler['hari_2_b'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedReguler['hari_2_b'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedReguler['hari_2_b'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedReguler['hari_2_b'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Mulai (Stepper)</label>
                                <input type="time" name="jam_mulai_reg_2" class="form-control" value="{{ $parsedReguler['jam_mulai_2'] }}" required>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Selesai</label>
                                <input type="text" name="jam_selesai_reg_2" class="form-control" value="{{ $parsedReguler['jam_selesai_2'] }}" required>
                            </div>
                        </div>
                    </div>

                    <div style="background: #f9fafb; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 20px;">
                        <h3 style="font-size: 15px; font-weight: 700; color: #111827; margin-bottom: 15px;">Jadwal Kelas Prestasi</h3>
                        
                        <div style="display: flex; gap: 15px; margin-bottom: 10px;">
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 1 (Sesi 1)</label>
                                <select name="hari_pres_1_a" class="form-control" style="font-size: 13px;" required>
                                    <option value="" @if(empty($parsedPrestasi['hari_1_a'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedPrestasi['hari_1_a'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedPrestasi['hari_1_a'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedPrestasi['hari_1_a'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedPrestasi['hari_1_a'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedPrestasi['hari_1_a'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedPrestasi['hari_1_a'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedPrestasi['hari_1_a'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 2 (Opsional)</label>
                                <select name="hari_pres_1_b" class="form-control" style="font-size: 13px;">
                                    <option value="" @if(empty($parsedPrestasi['hari_1_b'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedPrestasi['hari_1_b'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedPrestasi['hari_1_b'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedPrestasi['hari_1_b'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedPrestasi['hari_1_b'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedPrestasi['hari_1_b'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedPrestasi['hari_1_b'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedPrestasi['hari_1_b'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Mulai (Stepper)</label>
                                <input type="time" name="jam_mulai_pres_1" class="form-control" value="{{ $parsedPrestasi['jam_mulai_1'] }}" required>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Selesai</label>
                                <input type="text" name="jam_selesai_pres_1" class="form-control" value="{{ $parsedPrestasi['jam_selesai_1'] }}" required>
                            </div>
                        </div>

                        <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 1 (Sesi 2)</label>
                                <select name="hari_pres_2_a" class="form-control" style="font-size: 13px;" required>
                                    <option value="" @if(empty($parsedPrestasi['hari_2_a'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedPrestasi['hari_2_a'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedPrestasi['hari_2_a'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedPrestasi['hari_2_a'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedPrestasi['hari_2_a'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedPrestasi['hari_2_a'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedPrestasi['hari_2_a'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedPrestasi['hari_2_a'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Hari 2 (Opsional)</label>
                                <select name="hari_pres_2_b" class="form-control" style="font-size: 13px;">
                                    <option value="" @if(empty($parsedPrestasi['hari_2_b'])) selected @endif>- Tidak Ada -</option>
                                    <option value="Senin" @if($parsedPrestasi['hari_2_b'] === 'Senin') selected @endif>Senin</option>
                                    <option value="Selasa" @if($parsedPrestasi['hari_2_b'] === 'Selasa') selected @endif>Selasa</option>
                                    <option value="Rabu" @if($parsedPrestasi['hari_2_b'] === 'Rabu') selected @endif>Rabu</option>
                                    <option value="Kamis" @if($parsedPrestasi['hari_2_b'] === 'Kamis') selected @endif>Kamis</option>
                                    <option value="Jumat" @if($parsedPrestasi['hari_2_b'] === 'Jumat') selected @endif>Jumat</option>
                                    <option value="Sabtu" @if($parsedPrestasi['hari_2_b'] === 'Sabtu') selected @endif>Sabtu</option>
                                    <option value="Minggu" @if($parsedPrestasi['hari_2_b'] === 'Minggu') selected @endif>Minggu</option>
                                </select>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Mulai (Stepper)</label>
                                <input type="time" name="jam_mulai_pres_2" class="form-control" value="{{ $parsedPrestasi['jam_mulai_2'] }}" required>
                            </div>
                            <div style="flex: 1;">
                                <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Jam Selesai</label>
                                <input type="text" name="jam_selesai_pres_2" class="form-control" value="{{ $parsedPrestasi['jam_selesai_2'] }}" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label style="font-size: 12px; font-weight: bold; color: #4b5563;">Keterangan Tambahan (Muncul di bawah)</label>
                            <input type="text" name="keterangan_tambahan" class="form-control" value="{{ $parsedPrestasi['keterangan'] }}" required>
                        </div>
                    </div>

                    <div style="text-align: right; margin-bottom: 20px;">
                        <button type="submit" class="btn-save" style="padding: 10px 20px; font-size: 14px; background-color: #111827;">
                            <i class="ri-save-line"></i> Simpan Jadwal Kelas
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>