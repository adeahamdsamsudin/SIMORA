<?php

namespace App\Models;

use App\Models\Riwayat;
use App\Models\Temuan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $table = 'dokumen';

    protected $fillable = [
        'lokasi_gedung',
        'nama_rekaman',
        'level_dokumen',
        'no_rekaman',
        'file_dokumen',
        'keterangan',
        'status',
        'status_checklist',
        'masa_retensi',
        'pic_id',
        'petugas_id',
        'auditor_id',
        'file_upload_petugas',
        'keterangan_petugas',
        'file_perbaikan',
        'foto_perbaikan',
    ];

    // Relasi ke PIC (yang buat)
    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    protected $casts = [
        'foto_perbaikan' => 'array', // untuk multiple foto
    ];

    // Relasi ke user (dibuat oleh / sekretariat)
    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    // Relasi ke petugas
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    // Relasi ke auditor
    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    // Relasi ke temuan
    public function temuan()
    {
        return $this->hasMany(Temuan::class);
    }

    // Relasi ke riwayat
    public function riwayat()
    {
        return $this->hasMany(Riwayat::class);
    }
    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
