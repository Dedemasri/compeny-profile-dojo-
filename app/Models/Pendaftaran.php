<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    // Beri tahu Laravel nama tabel yang benar
    protected $table = 'pendaftaran';

    // Beri tahu Laravel primary key-nya bukan 'id', tapi 'id_pendaftaran'
    protected $primaryKey = 'id_pendaftaran';

    // Kolom apa saja yang boleh diisi dari formulir
    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'tgl_lahir',
        'no_hp',
        'file_akte',
    ];

    // Relasi balik ke User (Satu Pendaftaran milik Satu User)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Pembayaran (Satu Pendaftaran bisa punya banyak Pembayaran/Cicilan)
    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }
}