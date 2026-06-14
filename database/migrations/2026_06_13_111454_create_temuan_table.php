<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokumen_id')->nullable()->constrained('dokumen')->onDelete('set null');
            $table->foreignId('sekretariat_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('auditor_id')->constrained('users')->onDelete('cascade');
            $table->string('lokasi_temuan')->nullable();
            $table->text('catatan_temuan');
            $table->string('foto_temuan')->nullable();
            $table->enum('status', ['open', 'proses', 'closed'])->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temuan');
    }
};
