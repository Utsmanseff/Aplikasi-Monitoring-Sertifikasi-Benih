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
        Schema::create('pemohon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->nullable();
            $table->string('nama_lengkap');
            $table->string('nik');
            $table->string('alamat');
            $table->string('no_hp');
            $table->string('email')->unique();
            $table->enum('jenis_usaha', ['perorangan', 'kelompok tani', 'perusahaan']);
            $table->string('nib')->nullable();
            $table->foreignId('status_pemohon_id')->constrained('status_pemohon')->onDelete('cascade');
            $table->string('surat_rekomendasi')->nullable();
            $table->string('file_ktp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemohon');
    }
};
