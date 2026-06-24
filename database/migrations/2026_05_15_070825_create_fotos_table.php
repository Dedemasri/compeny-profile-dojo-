<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
        Schema::create('foto', function (Blueprint $table) {
            $table->id('id_foto'); 
            $table->string('file_foto'); 
            $table->string('judul')->nullable(); 
            $table->timestamps();
            
            // HAPUS bagian foreign key admin_idadmin di sini
        });
    }

    public function down()
    {
        Schema::dropIfExists('foto');
    }
};