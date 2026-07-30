<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // PENTING: Kolom role dimasukkan
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // PENTING: Relasi ke AlumniProfile
    public function alumniProfile()
    {
        return $this->hasOne(AlumniProfile::class, 'user_id');
    }
}