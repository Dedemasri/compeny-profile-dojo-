<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id('id_admin'); // Primary Key
            $table->string('nama'); // KEMBALI ADA
            $table->string('email')->unique();
            $table->string('password');
            $table->string('no_hp')->nullable(); // KEMBALI ADA
            $table->string('foto_profil')->nullable(); // KEMBALI ADA
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admins');
    }
};