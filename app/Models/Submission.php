<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'user_id',
        'catatan_siswa',
        'lampiran_file',
        'nilai',
        'catatan_guru',
        'is_terlambat',
    ];

    // Otomatis mengubah data JSON database menjadi Array PHP dan sebaliknya
    protected $casts = [
        'lampiran_file' => 'array',
        'is_terlambat' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}