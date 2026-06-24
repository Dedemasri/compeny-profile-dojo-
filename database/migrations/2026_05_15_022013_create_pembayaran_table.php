<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('pembayaran', function (Blueprint $table) {
        $table->id('id_pembayaran'); 
        $table->unsignedBigInteger('id_pendaftaran');
        $table->string('bukti_bayar'); 
        
        // PASTIKAN BARIS INI ADA
        $table->string('status')->default('Menunggu Verifikasi'); 
        
        $table->timestamps();

        $table->foreign('id_pendaftaran')->references('id_pendaftaran')->on('pendaftaran')->onDelete('cascade');
    });
}

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};