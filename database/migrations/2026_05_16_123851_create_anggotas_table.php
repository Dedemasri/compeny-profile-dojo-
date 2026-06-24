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
    Schema::create('anggotas', function (Blueprint $table) {
        $table->id('id_anggota'); // PK
        $table->unsignedBigInteger('admin_id_admin')->nullable(); // FK ke admin
        $table->unsignedBigInteger('id_pendaftaran'); // FK ke pendaftaran
        $table->string('status_2')->default('Aktif');
        $table->date('tgl_masuk');
        $table->string('sabuk')->default('Putih');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
