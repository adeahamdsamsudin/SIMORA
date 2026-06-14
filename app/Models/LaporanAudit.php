<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanAudit extends Model
{
    use HasFactory;

    protected $table = 'laporan_audit';

    protected $fillable = [
        'auditor_id',
        'sekretariat_id',
        'dokumen_id',
        'penilaian',
        'file_laporan',
        'keterangan',
    ];

    // Relasi ke Auditor
    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    // Relasi ke Sekretariat
    public function sekretariat()
    {
        return $this->belongsTo(User::class, 'sekretariat_id');
    }

    // Relasi ke Dokumen
    public function dokumen()
    {
        return $this->belongsTo(Dokumen::class, 'dokumen_id');
    }
}
