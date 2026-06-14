<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id();

            // Data dokumen
            $table->string('lokasi_gedung');
            $table->string('nama_rekaman');
            $table->string('level_dokumen')->nullable();
            $table->string('no_rekaman')->unique();
            $table->string('file_dokumen')->nullable(); // File PDF
            $table->text('keterangan')->nullable();

            // Status (sudah termasuk uploaded)
            $table->enum('status', ['proses', 'uploaded', 'diajukan', 'terverifikasi', 'temuan', 'close'])->default('proses');
            $table->enum('status_checklist', ['online', 'manual'])->default('manual');
            $table->string('masa_retensi')->nullable(); // contoh: 3 Tahun

            // PIC (yang buat) - dari user yang login sebagai sekretariat
            $table->foreignId('pic_id')->constrained('users')->onDelete('cascade');

            // Relasi ke petugas (yang ditugasi)
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');

            // Relasi ke auditor (yang ditugasi)
            $table->foreignId('auditor_id')->nullable()->constrained('users')->onDelete('set null');

            // File upload dari petugas
            $table->string('file_upload_petugas')->nullable();
            $table->text('keterangan_petugas')->nullable();

            // File perbaikan temuan
            $table->string('file_perbaikan')->nullable();
            $table->text('foto_perbaikan')->nullable(); // simpan json untuk multiple foto

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};
