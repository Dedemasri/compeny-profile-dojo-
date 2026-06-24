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
        Schema::create('pelatih', function (Blueprint $table) {
            $table->id('id_pelatih'); // Primary Key
            
            // Foreign key ke Admin (dibuat nullable agar form bisa jalan dulu)
            $table->integer('admin_id_admin')->nullable(); 
            
            $table->string('nama');
            $table->string('foto_pelatih');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelatih');
    }
};
