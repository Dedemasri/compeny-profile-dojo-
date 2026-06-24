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
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            
            // Kolom untuk Teks Beranda (Hero Section)
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_desc')->nullable();
            
            // Kolom untuk Deskripsi Tentang Kami
            $table->text('about_desc')->nullable();
            $table->string('about_image')->nullable();
            
            // Kolom untuk Angka Statistik Dojo
            $table->integer('stat_murid')->default(0);
            $table->integer('stat_sabuk')->default(0);
            $table->integer('stat_tahun')->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
