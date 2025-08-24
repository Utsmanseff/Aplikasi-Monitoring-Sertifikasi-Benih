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
        Schema::create('permohonan_sertifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pemohon')->constrained('pemohon')->onDelete('cascade');
            $table->foreignId('id_varietas')->constrained('varietas')->onDelete('cascade');
            $table->foreignId('id_kelas_benih')->constrained('kelas_benih')->onDelete('cascade');
            $table->foreignId('id_status_permohonan')->default(1)->constrained('status_permohonan')->onDelete('cascade');
            $table->decimal('luas_lahan', 8, 2);
            $table->string('lokasi_lahan');
            $table->integer('jumlah_benih');
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_disetujui')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_sertifikasi');
    }
};
