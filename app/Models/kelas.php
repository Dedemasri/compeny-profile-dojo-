<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'kelas';
    
    // Primary key
    protected $primaryKey = 'id_kelas';

    // Matikan timestamps jika di ERD/tabel Anda tidak ada kolom created_at & updated_at
    public $timestamps = false;

    // Kolom yang diizinkan untuk diisi dari formulir
    protected $fillable = [
        'nama_kelas',
        'jadwal',
        'deskripsi_kelas'
    ];
}