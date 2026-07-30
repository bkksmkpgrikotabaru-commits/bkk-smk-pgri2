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
        // PENTING: Harus 'job_vacancies', BUKAN 'jobs'
        Schema::create('job_vacancies', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('company_name');
    $table->text('description');
    $table->text('requirements');
    $table->enum('type', ['Full-time', 'Internship', 'Part-time'])->default('Full-time');
    $table->string('department_target')->nullable();
    $table->enum('status', ['active', 'closed'])->default('active');
    
    // KOLOM BARU: BIAYA MANUAL, REKENING, ALUR TES, & LINK GRUP WA
    $table->integer('admin_fee')->default(55000); // Nominal bisa 55.000 atau 57.000
    $table->string('bank_info')->default('Bank BRI: 1234-01-000000-53-0 a.n BKK SMKS PGRI 2 KOTA BARU');
    $table->text('test_flow')->nullable(); // Alur tes & ketentuan
    $table->string('wa_group_link')->nullable(); // Link Grup WA Loker
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};