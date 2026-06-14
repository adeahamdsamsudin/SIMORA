<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temuan extends Model
{
    use HasFactory;

    protected $table = 'temuan';

    protected $fillable = [
        'dokumen_id',
        'sekretariat_id',
        'auditor_id',
        'lokasi_temuan',
        'catatan_temuan',
        'foto_temuan',
        'status',
        'status_perbaikan',
        'keterangan_perbaikan',
        'foto_perbaikan_sekretariat',
        'diperbaiki_at',
    ];

    protected $casts = [
        'diperbaiki_at' => 'datetime',
    ];

    // Relasi ke dokumen
    public function dokumen()
    {
        return $this->belongsTo(Dokumen::class);
    }

    // Relasi ke sekretariat (PIC dokumen)
    public function sekretariat()
    {
        return $this->belongsTo(User::class, 'sekretariat_id');
    }

    // Relasi ke auditor
    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }
}
