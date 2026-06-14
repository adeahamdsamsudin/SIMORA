<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE temuan MODIFY COLUMN status_perbaikan ENUM('belum', 'sudah', 'ditolak') NOT NULL DEFAULT 'belum'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE temuan MODIFY COLUMN status_perbaikan ENUM('belum', 'sudah') NOT NULL DEFAULT 'belum'");
    }
};
