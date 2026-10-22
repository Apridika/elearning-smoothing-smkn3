<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Classroom; // Import Model Classroom

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'role',
    ];

    // Relasi Many-to-Many ke Classroom (Siswa mengikuti banyak kelas)
    public function classrooms()
    {
        return $this->belongsToMany(Classroom::class)->withTimestamps();
    }
}