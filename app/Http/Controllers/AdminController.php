<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use App\Models\Foto;
use App\Models\Anggota;
use App\Models\CompanyProfile;  

class AdminController extends Controller
{
    // Cek Login Middleware (Sederhana)
    private function checkLogin() 
    {
        if (!session()->has('admin_logged_in')) {
            return redirect('/login-admin')->send();
        }
    }

    // Fungsi untuk memproses login statis
    public function login(Request $request)
    {
        $admin_user = "admin_dojo";
        $admin_pass = "mahartajaya123";

        $input_user = $request->input('username');
        $input_pass = $request->input('password');

        if ($input_user == $admin_user && $input_pass == $admin_pass) {
            $request->session()->put('admin_logged_in', true);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    // ==========================================
    // FUNGSI DASHBOARD UTAMA
    // ==========================================
    public function index() 
    {
        $this->checkLogin();
        
        $stats = [
            'total_pendaftar' => Pendaftaran::count(),
            'perlu_verifikasi' => Pembayaran::where('status', 'Menunggu Verifikasi')->count(),
            'total_anggota' => Anggota::count() 
        ];
        
        $pembayaran = Pembayaran::with('pendaftaran')->latest()->get();
        
        return view('admin.admin-dashboard', compact('stats', 'pembayaran'));
    }

    // ==========================================
    // PENDAFTARAN & PEMBAYARAN
    // ==========================================
    public function pendaftaran() 
    {
        $this->checkLogin();
        $data = Pendaftaran::latest()->get();
        return view('admin.daftar_pendaftaran_admin', compact('data'));
    }

    public function pembayaran() 
    {
        $this->checkLogin();
        $data = Pembayaran::with('pendaftaran')->latest()->get();
        return view('admin.daftar_pembayaran_admin', compact('data'));
    }

    public function konfirmasiPembayaran($id) 
    {
        $this->checkLogin();
        
        $bayar = Pembayaran::with('pendaftaran')->findOrFail($id);
        
        // 1. Ubah status pembayarannya
        $bayar->update(['status' => 'Dikonfirmasi']);
        
        // 2. Cek apakah orang ini sudah ada di tabel anggota agar tidak ganda
        $cek_anggota = Anggota::where('id_pendaftaran', $bayar->id_pendaftaran)->first();
        
        if(!$cek_anggota) {
            // 3. Masukkan data ke tabel database Anggota
            Anggota::create([
                'id_pendaftaran' => $bayar->id_pendaftaran,
                'status_2' => 'Aktif',
                'tgl_masuk' => now(),
                'sabuk' => 'Putih'
            ]);
        }
        
        return back()->with('success', 'Pembayaran disetujui! Pendaftar resmi menjadi Anggota.');
    }

    // ==========================================
    // PENGELOLAAN ANGGOTA
    // ==========================================
    public function anggota() 
    {
        $this->checkLogin();
        $data = Anggota::with('pendaftaran')->latest()->get();
        return view('admin.daftar_anggota_admin', compact('data'));
    }

    public function editAnggota($id) 
    {
        $this->checkLogin();
        $anggota = Anggota::with('pendaftaran')->findOrFail($id); 
        return view('admin.edit_anggota', compact('anggota'));
    }

    public function updateAnggota(Request $request, $id) 
{
    $this->checkLogin();
    
    // Pastikan validasi menyertakan status_prestasi
    $request->validate([
        'sabuk' => 'required|string|max:255',
        'status_2' => 'required|string|max:255',
        'status_prestasi' => 'required|string|max:20' // Tambahkan ini
    ]);

    $anggota = Anggota::findOrFail($id);
    
    $anggota->update([
        'sabuk' => $request->sabuk,
        'status_2' => $request->status_2,
        'status_prestasi' => $request->status_prestasi, // Pastikan baris ini ada
    ]);

    return redirect('/admin/anggota')->with('success', 'Data anggota berhasil diperbarui!');
}

    public function hapusAnggota($id) 
    {
        $this->checkLogin();
        $anggota = Anggota::findOrFail($id);
        $anggota->delete(); 
        return back()->with('success', 'Anggota berhasil dihapus secara permanen!');
    }

    // ==========================================
    // PENGELOLAAN GALERI FOTO
    // ==========================================
    public function galeri() 
    {
        $this->checkLogin();
        $fotos = Foto::latest()->get();
        
        // Langsung panggil nama filenya tanpa embel-embel nama folder
        return view('admin.admin_galeri', compact('fotos')); 
    }

    public function uploadFoto(Request $request) 
    {
        $this->checkLogin();

        // 1. Tambahkan validasi untuk deskripsi_foto
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi_foto' => 'required|string', // <-- BARIS BARU
            'file_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ], [
            'file_foto.max' => 'Ukuran gambar maksimal adalah 2MB.',
            'file_foto.image' => 'File harus berupa gambar (JPG, PNG).',
            'file_foto.required' => 'Gambar wajib diisi.',
            'judul.required' => 'Judul aktivitas wajib diisi.',
            'deskripsi_foto.required' => 'Deskripsi foto wajib diisi.' // <-- BARIS BARU
        ]);

        if ($request->hasFile('file_foto')) {
            $file = $request->file('file_foto');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            
            // Simpan fisik file gambar ke folder
            $file->storeAs('public/galeri', $nama_file);

            // 2. Tambahkan deskripsi_foto ke dalam perintah simpan Database
            Foto::create([
                'file_foto' => $nama_file,
                'judul' => $request->judul,
                'deskripsi_foto' => $request->deskripsi_foto // <-- BARIS BARU
            ]);

            return back()->with('success', 'Foto dan deskripsi berhasil ditambahkan ke galeri!');
        }

        return back()->withErrors(['file_foto' => 'Terjadi kesalahan, gagal mengunggah foto.']);
    }

    public function hapusFoto($id) 
    {
        $this->checkLogin(); 
        
        $foto = Foto::findOrFail($id);
        Storage::delete('public/galeri/' . $foto->file_foto);
        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus dari galeri!');
    }

    // ==========================================
    // PROFIL ADMIN
    // ==========================================
    public function profile() 
    {
        $this->checkLogin();
        
        if (!session()->has('admin_profile')) {
            session()->put('admin_profile', [
                'nama' => 'Dede Masriansyah',
                'email' => 'Masriansyahd@gmail.com',
                'username' => 'admin_dojo'
            ]);
        }
        
        $admin = (object) session('admin_profile');
        
        return view('admin.admin_profile', compact('admin'));
    }

    public function updateProfile(Request $request) 
    {
        $this->checkLogin();
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $current_profile = session('admin_profile', [
            'username' => 'admin_dojo'
        ]);
        
        $current_profile['nama'] = $request->nama;
        $current_profile['email'] = $request->email;
        
        session()->put('admin_profile', $current_profile);
        session()->save(); 

        if($request->filled('password')) {
            return back()
                ->with('error', 'Gagal: Password tidak bisa diubah lewat form karena menggunakan sistem login statis.')
                ->with('success', 'Nama dan Email berhasil diperbarui!');
        }

        return back()->with('success', 'Profil Admin berhasil diperbarui!');
    }
    // Fungsi untuk menampilkan halaman Kelola Web
    public function kelolaCompanyProfile()
    {
        $profil = \App\Models\CompanyProfile::first();
        $kelasReguler = \App\Models\Kelas::where('nama_kelas', 'Kelas Reguler')->first();
        $kelasPrestasi = \App\Models\Kelas::where('nama_kelas', 'Kelas Prestasi')->first();
        
        // Parse data jadwal untuk di-display di form
        $parsedReguler = $this->parseJadwalKelas($kelasReguler, 'reguler');
        $parsedPrestasi = $this->parseJadwalKelas($kelasPrestasi, 'prestasi');
        
        // Tambahkan baris ini untuk mengambil semua data pelatih
        $pelatihs = \App\Models\Pelatih::all(); 
        
        // Jangan lupa tambahkan 'pelatihs' di dalam compact
        return view('admin.kelola_company_profile', compact('profil', 'kelasReguler', 'kelasPrestasi', 'parsedReguler', 'parsedPrestasi', 'pelatihs')); 
    }

    // Fungsi untuk parse data jadwal dari deskripsi_kelas
    private function parseJadwalKelas($kelas, $type = 'reguler')
    {
        $data = [
            'hari_1_a' => '',
            'hari_1_b' => '',
            'jam_mulai_1' => '',
            'jam_selesai_1' => '',
            'hari_2_a' => '',
            'hari_2_b' => '',
            'jam_mulai_2' => '',
            'jam_selesai_2' => '',
            'keterangan' => ''
        ];

        if (!$kelas || !$kelas->deskripsi_kelas) {
            return $data;
        }

        $lines = explode("\n", $kelas->deskripsi_kelas);
        
        if ($type === 'reguler') {
            // Format: "Senin & Jumat: 19:00 WIB – selesai"
            foreach ($lines as $index => $line) {
                if (trim($line) && strpos($line, ':') !== false) {
                    list($hari_part, $jam_part) = explode(':', $line, 2);
                    $jam_part = trim($jam_part);
                    
                    // Extract jam mulai dan jam selesai
                    if (preg_match('/(\d{2}:\d{2})\s+WIB\s+–\s+(.+)/', $jam_part, $matches)) {
                        $jam_mulai = $matches[1];
                        $jam_selesai = trim($matches[2]);
                        
                        if ($index === 0) {
                            // Sesi 1
                            $this->extractHari($hari_part, $data, '1_');
                            $data['jam_mulai_1'] = $jam_mulai;
                            $data['jam_selesai_1'] = $jam_selesai;
                        } else if ($index === 1) {
                            // Sesi 2
                            $this->extractHari($hari_part, $data, '2_');
                            $data['jam_mulai_2'] = $jam_mulai;
                            $data['jam_selesai_2'] = $jam_selesai;
                        }
                    }
                }
            }
        } else if ($type === 'prestasi') {
            // Format: "Senin & Jumat: 19:00 – 21:00 WIB" atau "Senin & Jumat: 19:00 – 21:00"
            $keterangan_started = false;
            foreach ($lines as $index => $line) {
                $line = trim($line);
                
                if (!$line) {
                    $keterangan_started = true;
                    continue;
                }
                
                if ($keterangan_started) {
                    $data['keterangan'] = $line;
                    break;
                }
                
                if (strpos($line, ':') !== false) {
                    list($hari_part, $jam_part) = explode(':', $line, 2);
                    $jam_part = trim($jam_part);
                    
                    // Extract jam mulai dan jam selesai (bisa dengan atau tanpa WIB)
                    if (preg_match('/(\d{2}:\d{2})\s+–\s+(.+?)(\s+WIB)?$/', $jam_part, $matches)) {
                        $jam_mulai = $matches[1];
                        $jam_selesai = trim($matches[2]); // Ini akan menyimpan tanpa WIB
                        
                        if ($index === 0) {
                            // Sesi 1
                            $this->extractHari($hari_part, $data, '1_');
                            $data['jam_mulai_1'] = $jam_mulai;
                            $data['jam_selesai_1'] = $jam_selesai;
                        } else if ($index === 1) {
                            // Sesi 2
                            $this->extractHari($hari_part, $data, '2_');
                            $data['jam_mulai_2'] = $jam_mulai;
                            $data['jam_selesai_2'] = $jam_selesai;
                        }
                    }
                }
            }
        }

        return $data;
    }

    // Helper function untuk extract hari dari string dengan & separator
    private function extractHari($hari_string, &$data, $prefix)
    {
        $hari_string = trim($hari_string);
        
        if (strpos($hari_string, ' & ') !== false) {
            list($hari_a, $hari_b) = explode(' & ', $hari_string, 2);
            $data['hari_' . $prefix . 'a'] = trim($hari_a);
            $data['hari_' . $prefix . 'b'] = trim($hari_b);
        } else {
            $data['hari_' . $prefix . 'a'] = $hari_string;
            $data['hari_' . $prefix . 'b'] = '';
        }
    }

    // Fungsi sementara untuk tombol simpan (agar tidak error saat diklik)
    public function simpanCompanyProfile(Request $request)
    {
        // Cari data profil pertama, jika belum ada, buat baru
        $profil = CompanyProfile::first();
        if (!$profil) {
            $profil = new CompanyProfile();
        }

        // Masukkan data teks dan angka dari form
        $profil->hero_subtitle = $request->hero_subtitle;
        $profil->hero_desc = $request->hero_desc;
        $profil->about_desc = $request->about_desc;
        $profil->stat_murid = $request->stat_murid;
        $profil->stat_sabuk = $request->stat_sabuk;
        $profil->stat_tahun = $request->stat_tahun;

        // Proses jika Admin mengupload gambar baru
        if ($request->hasFile('about_image')) {
            $file = $request->file('about_image');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            // Simpan gambar ke folder public/image
            $file->move(public_path('image'), $nama_file);
            $profil->about_image = $nama_file;
        }

        // Simpan semua ke database
        $profil->save();

        return back()->with('success', 'Luar Biasa! Profil Dojo berhasil diperbarui ke database!');
    }

// ==========================================
    // FUNGSI TAMBAH PELATIH
    // ==========================================
    public function simpanPelatih(Request $request)
    {
        $this->checkLogin();

        $request->validate([
            'nama' => 'required|string|max:255',
            'foto_pelatih' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nama_file = '';
        if ($request->hasFile('foto_pelatih')) {
            $file = $request->file('foto_pelatih');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            // Menyimpan gambar ke dalam folder public/image
            $file->move(public_path('image'), $nama_file);
        }

        // Menyimpan data ke tabel pelatih
        \App\Models\Pelatih::create([
            'nama' => $request->nama,
            'foto_pelatih' => $nama_file
        ]);

        return back()->with('success', 'Hebat! Data Pelatih berhasil ditambahkan ke database.');
    }
// ==========================================
    // FUNGSI UPDATE DATA PELATIH
    // ==========================================
    public function updatePelatih(Request $request, $id)
    {
        $this->checkLogin();
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'foto_pelatih' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Boleh kosong jika tidak ganti foto
        ]);

        $pelatih = \App\Models\Pelatih::findOrFail($id);
        $pelatih->nama = $request->nama;

        // Jika Admin mengunggah foto baru
        if ($request->hasFile('foto_pelatih')) {
            // Hapus foto lama dari folder image agar tidak menumpuk
            if ($pelatih->foto_pelatih && file_exists(public_path('image/' . $pelatih->foto_pelatih))) {
                unlink(public_path('image/' . $pelatih->foto_pelatih));
            }

            $file = $request->file('foto_pelatih');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('image'), $nama_file);
            $pelatih->foto_pelatih = $nama_file;
        }

        $pelatih->save();
        return back()->with('success', 'Data Pelatih berhasil diperbarui!');
    }

    // ==========================================
    // FUNGSI HAPUS PELATIH
    // ==========================================
    public function hapusPelatih($id)
    {
        $this->checkLogin();
        $pelatih = \App\Models\Pelatih::findOrFail($id);

        // Hapus foto fisik dari folder
        if ($pelatih->foto_pelatih && file_exists(public_path('image/' . $pelatih->foto_pelatih))) {
            unlink(public_path('image/' . $pelatih->foto_pelatih));
        }

        $pelatih->delete();
        return back()->with('success', 'Pelatih berhasil dihapus dari sistem!');
    }
    // ==========================================
    // FUNGSI TAMBAH KELAS / PROGRAM
    // ==========================================
    public function simpanKelas(Request $request)
    {
        $this->checkLogin();

        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'jadwal' => 'required|date',
            'deskripsi_kelas' => 'required|string',
        ]);

        // Menyimpan data ke tabel kelas
        \App\Models\Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jadwal' => $request->jadwal,
            'deskripsi_kelas' => $request->deskripsi_kelas
        ]);

        return back()->with('success', 'Mantap! Program Kelas baru berhasil ditambahkan.');
    }

    // Fungsi untuk memperbarui 2 jadwal kelas tetap
    public function updateKelasDefault(Request $request)
    {
        $this->checkLogin();

        // 1. GABUNGKAN DATA KELAS REGULER
        // Gabungkan Hari 1 dan Hari 2 (jika Hari 2 diisi, tambahkan simbol "&")
        $hariReg1 = $request->hari_reg_1_a . ($request->hari_reg_1_b ? ' & ' . $request->hari_reg_1_b : '');
        $hariReg2 = $request->hari_reg_2_a . ($request->hari_reg_2_b ? ' & ' . $request->hari_reg_2_b : '');
        
        $jamReg1 = $request->jam_mulai_reg_1 . ' WIB – ' . $request->jam_selesai_reg_1;
        $jamReg2 = $request->jam_mulai_reg_2 . ' WIB – ' . $request->jam_selesai_reg_2;

        $descReguler = "$hariReg1: $jamReg1\n$hariReg2: $jamReg2";

        // 2. GABUNGKAN DATA KELAS PRESTASI
        $hariPres1 = $request->hari_pres_1_a . ($request->hari_pres_1_b ? ' & ' . $request->hari_pres_1_b : '');
        $hariPres2 = $request->hari_pres_2_a . ($request->hari_pres_2_b ? ' & ' . $request->hari_pres_2_b : '');
        
        // Format jam prestasi dengan deteksi otomatis WIB
        $jamPres1 = $request->jam_mulai_pres_1 . ' – ' . $this->formatJamSelesai($request->jam_selesai_pres_1);
        $jamPres2 = $request->jam_mulai_pres_2 . ' – ' . $this->formatJamSelesai($request->jam_selesai_pres_2);

        $descPrestasi = "$hariPres1: $jamPres1\n$hariPres2: $jamPres2\n\n" . $request->keterangan_tambahan;

        // 3. SIMPAN KE DATABASE
        \App\Models\Kelas::updateOrCreate(
            ['nama_kelas' => 'Kelas Reguler'],
            ['jadwal' => date('Y-m-d'), 'deskripsi_kelas' => $descReguler]
        );

        \App\Models\Kelas::updateOrCreate(
            ['nama_kelas' => 'Kelas Prestasi'],
            ['jadwal' => date('Y-m-d'), 'deskripsi_kelas' => $descPrestasi]
        );

        return back()->with('success', 'Berhasil! Jadwal Kelas telah diperbarui dengan format dropdown yang baru.');
    }

    // Helper function untuk format jam selesai dengan deteksi otomatis WIB
    private function formatJamSelesai($jamSelesai)
    {
        // Cek apakah format jam (HH:MM)
        if (preg_match('/^\d{2}:\d{2}$/', trim($jamSelesai))) {
            return trim($jamSelesai) . ' WIB';
        }
        // Jika bukan format jam, return apa adanya
        return trim($jamSelesai);
    }
    
}
