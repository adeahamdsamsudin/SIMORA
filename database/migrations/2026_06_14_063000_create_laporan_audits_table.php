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
        Schema::create('laporan_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auditor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('sekretariat_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('dokumen_id')->nullable()->constrained('dokumen')->onDelete('set null');
            $table->string('penilaian'); // e.g. "85", "A", or descriptive score
            $table->string('file_laporan'); // path to uploaded PDF document
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_audit');
    }
};
