<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data', function (Blueprint $table) {
            $table->id();
            $table->string('plantation_code', 50)->nullable();
            $table->string('lokasi', 50)->nullable();
            $table->string('status', 50)->nullable();
            $table->string('kode_bibit_lokasi', 50)->nullable();
            $table->decimal('luas_aktif_tanaman', 12, 2)->nullable();
            $table->decimal('luas_bruto', 12, 2)->nullable();
            $table->decimal('luas_netto', 12, 2)->nullable();
            $table->date('tanggal_mulai_tanam')->nullable();
            $table->date('tanggal_mulai_perawatan')->nullable();
            $table->unsignedInteger('populasi_awal')->nullable();
            $table->unsignedInteger('populasi_akhir')->nullable();
            $table->date('tanggal_perubahan_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data');
    }
};
