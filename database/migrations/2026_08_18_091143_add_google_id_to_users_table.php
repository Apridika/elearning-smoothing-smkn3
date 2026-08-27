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
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->after('id');
            $table->string('password')->nullable()->change(); // Biarkan password nullable jika login via Google
            $table->string('role')->default('siswa')->after('email'); // Role pilihan: 'siswa' (default) atau 'guru'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom google_id dan role jika migrasi di-rollback
            $table->dropColumn(['google_id', 'role']);
        });
    }
};