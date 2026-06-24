<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function prosesPembayaran(Request $request)
    {
        // 1. Validasi input
        // Memastikan id_pendaftaran ada dan bukti bayar berupa gambar/pdf maks 2MB
        $request->validate([
            'id_pendaftaran' => 'required',
            'bukti_bayar' => 'required|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        // 2. Proses upload file Bukti Bayar
        // File akan disimpan di folder storage/app/public/bukti_bayar
        $nama_file_bukti = time() . '_bukti_' . $request->file('bukti_bayar')->getClientOriginalName();
        $request->file('bukti_bayar')->storeAs('public/bukti_bayar', $nama_file_bukti);

        // 3. Simpan data ke tabel database
        Pembayaran::create([
            'id_pendaftaran' => $request->id_pendaftaran,
            'bukti_bayar' => $nama_file_bukti,
            'status' => 'Menunggu Verifikasi' // Status awal saat pertama kali upload
        ]);

        // 4. Hapus session id_pendaftaran agar tidak bisa dipakai ulang
        $request->session()->forget('id_pendaftaran');
        $request->session()->forget('nama_pendaftar');

        // 5. Arahkan pengguna ke halaman Sukses
        // ... di dalam method prosesPembayaran ...

// Ambil ID-nya dulu sebelum session di-forget
$id_terdaftar = $request->id_pendaftaran;

// Hapus session lama (opsional, tapi lebih rapi jika menggunakan 'with')
$request->session()->forget('id_pendaftaran');
$request->session()->forget('nama_pendaftar');

// Arahkan ke halaman sukses Sambil membawa ID pendaftaran
return redirect('/sukses')->with('id_pendaftaran', $id_terdaftar);
    }
}