<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniProfile extends Model
{
    use HasFactory;

    // Nama tabel di database SQLite
    protected $table = 'alumni_profiles';

    // Mengizinkan semua kolom diisi data
    protected $guarded = ['id'];

    // Relasi balik ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}