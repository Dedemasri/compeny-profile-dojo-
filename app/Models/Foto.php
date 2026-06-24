<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto'; 
    protected $primaryKey = 'id_foto';

    // Hilangkan admin_idadmin
    protected $fillable = [
        'file_foto', 
        'judul',
        'deskripsi_foto'
    ];
    
    // Relasi public function admin() dihapus saja
}