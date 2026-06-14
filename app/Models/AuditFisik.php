<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditFisik extends Model
{
    use HasFactory;

    protected $table = 'audit_fisik';

    protected $fillable = [
        'auditor_id',
        'sekretariat_id',
        'keterangan',
        'foto',
        'keterangan_perbaikan',
        'foto_perbaikan',
        'catatan_auditor',
        'status',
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
}
