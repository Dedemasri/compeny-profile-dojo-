<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; 

class Admin extends Authenticatable
{
    use HasFactory;

    protected $table = 'admins';
    protected $primaryKey = 'id_admin';

    // Kembalikan seperti semula
    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
    ];
    
    // Relasi public function fotos() dihapus saja
}