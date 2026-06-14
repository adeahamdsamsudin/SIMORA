<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekretariat_petugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sekretariat_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // prevent duplicate
            $table->unique(['sekretariat_id', 'petugas_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sekretariat_petugas');
    }
};
