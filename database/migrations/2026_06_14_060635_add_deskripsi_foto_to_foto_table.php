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
        Schema::table('foto', function (Blueprint $table) {
            // Menambahkan kolom deskripsi_foto setelah kolom judul
            $table->text('deskripsi_foto')->nullable()->after('judul');
        });
    }

    public function down()
    {
        Schema::table('foto', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn('deskripsi_foto');
        });
    }
};
