<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi balik: Lamaran ini milik Lowongan tertentu
    public function job()
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    // Relasi balik: Lamaran ini dikirim oleh User/Alumni tertentu
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}