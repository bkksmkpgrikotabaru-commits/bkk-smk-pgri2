<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    // Memberitahu Eloquent bahwa nama tabelnya adalah 'job_vacancies'
    protected $table = 'job_vacancies';

    // Mengizinkan semua kolom diisi data
    protected $guarded = ['id'];

    // Relasi: Satu Lowongan Pekerjaan memiliki banyak Lamaran (Applications)
    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}