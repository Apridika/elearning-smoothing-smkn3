<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kelas', 'kode_kelas', 'deskripsi', 'guru_id'];

    // Relasi ke Guru Pengampu
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
    
    // Relasi ke Pengumuman Forum
    public function posts()
    {
        return $this->hasMany(Post::class)->latest();
    }
    public function members()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}