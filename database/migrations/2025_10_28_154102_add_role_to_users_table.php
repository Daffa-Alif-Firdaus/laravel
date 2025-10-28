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
            // --- DARI LANGKAH 2 RENCANA ---
            // Tambahkan kolom 'role' (admin atau user)
            // Default-nya adalah 'user'
            $table->string('role')->default('user')->after('email');
            // ---------------------------------
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // --- DARI LANGKAH 2 RENCANA ---
            // Untuk rollback (jika migrasi dibatalkan)
            $table->dropColumn('role');
            // ---------------------------------
        });
    }
};
