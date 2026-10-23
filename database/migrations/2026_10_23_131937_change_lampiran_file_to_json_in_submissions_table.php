<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus dulu tabel submissions yang lama jika ada
        Schema::dropIfExists('submissions');

        // Buat ulang tabel submissions dengan kolom lampiran_file bertipe json
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('catatan_siswa')->nullable();
            $table->json('lampiran_file')->nullable(); // Menggunakan tipe json untuk banyak file
            $table->timestamps();

            // Mencegah duplikat pengumpulan oleh siswa yang sama di tugas yang sama
            $table->unique(['assignment_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};