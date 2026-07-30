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
        Schema::create('alumni_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('no_wa', 20)->nullable();
            $table->string('nisn', 10)->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->enum('status', ['bekerja', 'kuliah', 'wirausaha', 'mencari_kerja', 'umum'])->default('mencari_kerja');
            $table->text('bidang_keahlian')->nullable();
            $table->text('pengalaman_kerja')->nullable();

            // KOLOM BARU: DETAIL BIODATA PELAMAR
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            // Ubah $table->integer('usia')->nullable(); menjadi:
            $table->string('usia')->nullable(); // Menampung teks seperti "17 Tahun 4 Bulan"
            $table->integer('tinggi_badan')->nullable(); // Dalam cm
            $table->integer('berat_badan')->nullable();  // Dalam kg
            $table->string('asal_sekolah')->nullable();
            $table->string('jurusan')->nullable();

            $table->string('cv_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_profiles');
    }
};