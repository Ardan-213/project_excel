<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantations', function (Blueprint $table) {

            $table->id();

            // Identitas Plantation
            $table->string('plantation_code', 20)->nullable();
            $table->string('lokasi', 50)->nullable();
            $table->string('status', 50)->nullable();
            $table->string('kode_bibit_lokasi', 50)->nullable();

            // Data Luas Tanaman
            $table->decimal('luas_aktif_tanaman', 12, 2)->nullable();
            $table->decimal('luas_bruto', 12, 2)->nullable();
            $table->decimal('luas_netto', 12, 2)->nullable();

            // Data Tanggal
            $table->date('tanggal_mulai_tanam')->nullable();
            $table->date('tanggal_mulai_perawatan')->nullable();

            // Data Populasi
            $table->unsignedInteger('populasi_awal')->nullable();
            $table->unsignedInteger('populasi_akhir')->nullable();

            // Perubahan Status
            $table->date('tanggal_perubahan_status')->nullable();

            // Timestamp
            $table->timestamps();

            // Index untuk mempercepat pencarian dan filter
            $table->index('plantation_code');
            $table->index('lokasi');
            $table->index('status');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantations');
    }
};
