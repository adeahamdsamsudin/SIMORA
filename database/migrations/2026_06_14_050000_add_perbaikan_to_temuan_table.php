<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom status_perbaikan dan keterangan_perbaikan ke tabel temuan
        Schema::table('temuan', function (Blueprint $table) {
            $table->enum('status_perbaikan', ['belum', 'sudah'])->default('belum')->after('status');
            $table->text('keterangan_perbaikan')->nullable()->after('status_perbaikan');
            $table->string('foto_perbaikan_sekretariat')->nullable()->after('keterangan_perbaikan');
            $table->timestamp('diperbaiki_at')->nullable()->after('foto_perbaikan_sekretariat');
        });

        // Tambah status 'temuan' dan 'closed' ke dokumen jika belum ada
        // (sudah ada di migration awal, tapi 'closed' bukan 'close')
        Schema::table('dokumen', function (Blueprint $table) {
            // Ganti enum status agar mencakup 'closed' (dengan d)
            $table->string('status')->default('proses')->change();
        });
    }

    public function down(): void
    {
        Schema::table('temuan', function (Blueprint $table) {
            $table->dropColumn(['status_perbaikan', 'keterangan_perbaikan', 'foto_perbaikan_sekretariat', 'diperbaiki_at']);
        });
    }
};
