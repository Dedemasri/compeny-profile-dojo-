<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatih extends Model
{
    use HasFactory;

    // Nama tabel di database (sesuai gambar ERD Anda)
    protected $table = 'pelatih';
    
    // Primary key di tabel (sesuai ERD)
    protected $primaryKey = 'id_pelatih';

    // Matikan timestamps jika di ERD/tabel Anda tidak ada kolom created_at & updated_at
    public $timestamps = false; 

    // Kolom yang diizinkan untuk diisi dari formulir
    protected $fillable = [
        'admin_id_admin', // Jika ingin mengaitkan dengan admin yang menambahkan pelatih
        'nama',
        'foto_pelatih'
    ];
}