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
        Schema::create('audit_fisik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auditor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('sekretariat_id')->constrained('users')->onDelete('cascade');
            $table->text('keterangan');
            $table->string('foto')->nullable();
            $table->enum('status', ['pending', 'done'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_fisik');
    }
};
