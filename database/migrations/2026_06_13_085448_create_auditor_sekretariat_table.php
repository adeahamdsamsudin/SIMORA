<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditor_sekretariat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auditor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('sekretariat_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // prevent duplicate
            $table->unique(['auditor_id', 'sekretariat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditor_sekretariat');
    }
};
