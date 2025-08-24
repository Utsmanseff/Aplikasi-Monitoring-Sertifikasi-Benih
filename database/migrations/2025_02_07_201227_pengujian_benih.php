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
        Schema::create('pengujian_benih', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_permohonan')->constrained('permohonan_sertifikasi')->onDelete('cascade');
            $table->foreignId('id_penguji')->constrained('users')->onDelete('cascade');
            $table->string('no_uji');
            $table->decimal('kadar_air', 5, 2);
            $table->decimal('daya_kecambah', 5, 2);
            $table->decimal('kemurnian', 5, 2);
            $table->decimal('benih_murni', 5, 2);
            $table->enum('kesehatan_benih', ['Bebas', 'Terinfeksi']);
            $table->enum('benih_gulma', ['Ada', 'Tidak Ada']);
            $table->enum('kondisi_pertumbuhan', ['Baik', 'Sedang', 'Buruk']);
            $table->enum('tingkat_keseragaman', ['Tinggi', 'Sedang', 'Rendah']);
            $table->boolean('bebas_hama_penyakit');
            $table->enum('kesimpulan', ['Lulus', 'Tidak Lulus']);
            $table->text('catatan_pengujian')->nullable();
            $table->date('tanggal_pengujian');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengujian_benih');
    }
};
