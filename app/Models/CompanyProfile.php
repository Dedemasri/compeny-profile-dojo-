<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    // Memberi tahu Laravel nama tabel yang benar di database
    protected $table = 'company_profiles';

    // Mengizinkan semua kolom diisi data dari form, kecuali kolom 'id'
    protected $guarded = ['id'];
}