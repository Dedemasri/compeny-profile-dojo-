<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota - Dojo Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>
<body class="admin-body">
    <main class="main-content" style="margin-left: 0; padding: 40px; max-width: 600px; margin: auto;">
        <h2 style="margin-bottom: 20px; color: #9B0A1A;">Edit Data Anggota</h2>
        
        <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            
            {{-- PENTING: Tambahkan enctype agar form bisa upload file --}}
            <form action="{{ url('/admin/anggota/update/' . $anggota->id_anggota) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Menampilkan Nama & Email (Hanya untuk dibaca / Read-Only) --}}
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Nama Anggota</label>
                    <input type="text" value="{{ $anggota->pendaftaran->nama ?? 'Nama Tidak Diketahui' }}" disabled style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; background-color: #f5f5f5; color: #666;">
                    <small style="color: #888;">*Nama diambil dari data pendaftaran.</small>
                </div>

                {{-- Edit Tingkatan Sabuk --}}
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tingkatan Sabuk</label>
                    <select name="sabuk" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="Putih" {{ $anggota->sabuk == 'Putih' ? 'selected' : '' }}>Sabuk Putih (Kyu 10)</option>
                        <option value="Kuning" {{ $anggota->sabuk == 'Kuning' ? 'selected' : '' }}>Sabuk Kuning (Kyu 8-7)</option>
                        <option value="Hijau" {{ $anggota->sabuk == 'Hijau' ? 'selected' : '' }}>Sabuk Hijau (Kyu 6)</option>
                        <option value="Biru" {{ $anggota->sabuk == 'Biru' ? 'selected' : '' }}>Sabuk Biru (Kyu 5-4)</option>
                        <option value="Cokelat" {{ $anggota->sabuk == 'Cokelat' ? 'selected' : '' }}>Sabuk Cokelat (Kyu 3-1)</option>
                        <option value="Hitam" {{ $anggota->sabuk == 'Hitam' ? 'selected' : '' }}>Sabuk Hitam (DAN 1-6)</option>
                    </select>
                </div>

                {{-- Tampilkan & Edit Akte Kelahiran --}}
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Akte Kelahiran</label>
                    
                    @if(!empty($anggota->pendaftaran->file_akte))
                        <div style="margin-bottom: 10px;">
                            <a href="{{ asset('storage/akte/' . $anggota->pendaftaran->file_akte) }}" target="_blank" style="display: inline-block; background-color: #e0f7fa; color: #00838f; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: 600;">
                                <i class="ri-file-text-line"></i> Lihat Akte Saat Ini
                            </a>
                        </div>
                    @endif
                    
                    <input type="file" name="file_akte" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; background-color: #fff;">
                    <small style="color: #888;">*Biarkan kosong jika tidak ingin mengubah Akte. (JPG/PNG/PDF)</small>
                </div>

                {{-- Edit Status Keanggotaan --}}
                <div style="margin-bottom: 25px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Status Keanggotaan</label>
                    <select name="status_2" id="statusSelect" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-weight: bold;">
                        <option value="Aktif" {{ $anggota->status_2 == 'Aktif' ? 'selected' : '' }} style="color: green;">Aktif</option>
                        <option value="Tidak Aktif" {{ $anggota->status_2 == 'Tidak Aktif' ? 'selected' : '' }} style="color: red;">Tidak Aktif</option>
                    </select>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" style="background-color: #9B0A1A; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold;">Simpan Perubahan</button>
                    <a href="{{ url('/admin/anggota') }}" style="background-color: #ddd; color: #333; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold;">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>