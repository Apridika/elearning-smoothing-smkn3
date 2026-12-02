<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['classroom_id', 'user_id', 'konten'];

    // Relasi ke Pembuat Pengumuman
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Kelas
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    // Relasi ke Komentar / Balasan Forum
    public function comments()
    {
        return $this->hasMany(Comment::class)->oldest();
    }
    
}