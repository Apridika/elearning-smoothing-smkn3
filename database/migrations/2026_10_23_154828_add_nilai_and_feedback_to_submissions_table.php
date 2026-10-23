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
    Schema::table('submissions', function (Blueprint $table) {
        $table->integer('nilai')->nullable()->after('lampiran_file');
        $table->text('catatan_guru')->nullable()->after('nilai');
    });
}

public function down(): void
{
    Schema::table('submissions', function (Blueprint $table) {
        $table->dropColumn(['nilai', 'catatan_guru']);
    });
}
};
