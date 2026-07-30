<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_vacancies')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status_lamaran', ['pending', 'disetujui', 'ditolak'])->default('pending');
            
            // KOLOM PEMBAYARAN ADMINISTRASI & KODE UNIK
            $table->integer('admin_fee')->default(50000); // Biaya standar Rp 50.000
            $table->integer('unique_code')->nullable();   // Kode unik 3 digit (misal: 142)
            $table->integer('total_payment')->nullable(); // Total nominal (Rp 50.142)
            $table->string('payment_proof')->nullable();  // File Bukti Transfer
            $table->enum('payment_status', ['unpaid', 'pending_verification', 'paid', 'rejected'])->default('unpaid');
            $table->text('test_schedule')->nullable();    // Informasi Jadwal & Lokasi Tes

            // KOLOM BARU: TAHAPAN & HASIL SELEKSI LENGKAP
            $table->string('selection_stage')->default('Tahap 1: Seleksi Berkas');
            $table->enum('selection_result', ['proses', 'lulus', 'tidak_lulus'])->default('proses');
            $table->text('selection_notes')->nullable(); // Petunjuk & Informasi Tes Selanjutnya
                    
            $table->timestamps();
            $table->unique(['job_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};