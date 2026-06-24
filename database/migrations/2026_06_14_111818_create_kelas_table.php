<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas'); // Primary Key
            
            // Foreign key ke Admin
            $table->integer('admin_id_admin')->nullable(); 
            
            $table->string('nama_kelas');
            $table->date('jadwal');
            $table->text('deskripsi_kelas');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kelas');
    }
};
