<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            // Membuat id_pendaftaran sebagai Primary Key (Auto Increment)
            $table->id('id_pendaftaran'); 
            //Ini merupakan penghubung ke akun yang sedang login
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Kolom-kolom sesuai dengan ERD
            $table->string('nama');
            $table->text('alamat'); // Menggunakan text karena alamat bisa panjang
            $table->date('tgl_lahir');
            $table->string('no_hp', 20); // Batas maksimal 20 karakter untuk nomor HP
            $table->string('file_akte'); // Menyimpan nama file/path dari file akte yang diupload
            
            // Otomatis membuat kolom created_at dan updated_at (Sangat disarankan di Laravel)
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pendaftaran');
    }
};