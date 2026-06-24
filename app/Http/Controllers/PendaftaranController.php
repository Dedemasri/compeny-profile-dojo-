<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran; // Memanggil Model Pendaftaran

class PendaftaranController extends Controller
{
    public function prosesPendaftaran(Request $request)
    {
        // 1. Validasi Input (Pastikan semua data terisi)
        $request->validate([
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string', // Hanya untuk tampilan, tidak masuk tabel sesuai ERD Anda
            'tgl_lahir' => 'required|date',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'file_akte' => 'required|mimes:jpg,jpeg,png,pdf|max:2048' // Maksimal 2MB
        ]);

        // 2. Proses Upload File Akte
        // File akan disimpan di folder storage/app/public/akte
        $nama_file_akte = time() . '_' . $request->file('file_akte')->getClientOriginalName();
        $request->file('file_akte')->storeAs('public/akte', $nama_file_akte);

        // 3. Simpan Data ke Database
        $pendaftaran = Pendaftaran::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'tgl_lahir' => $request->tgl_lahir,
            'no_hp' => $request->no_hp,
            'file_akte' => $nama_file_akte
        ]);

        // 4. Simpan ID Pendaftaran ke Session (Agar invoice tahu ini tagihan siapa)
        $request->session()->put('id_pendaftaran', $pendaftaran->id_pendaftaran);
        $request->session()->put('nama_pendaftar', $pendaftaran->nama);

        // 5. Arahkan ke halaman Invoice
        return redirect('/invoice');
    }
}