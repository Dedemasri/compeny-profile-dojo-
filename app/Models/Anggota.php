<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    // Beri tahu Laravel bahwa ID utamanya adalah id_anggota
    protected $primaryKey = 'id_anggota';
    
    protected $fillable = [
        'admin_id_admin', 'id_pendaftaran', 'status_2', 'tgl_masuk', 'sabuk'
    ];

    // Relasi untuk mengambil nama dan email dari tabel pendaftaran
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }
}