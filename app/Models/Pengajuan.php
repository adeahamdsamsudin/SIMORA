<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $fillable = [
        'dokumen_id',
        'sekretariat_id',
        'file_pengajuan',
        'keterangan',
        'status',
    ];

    public function dokumen()
    {
        return $this->belongsTo(Dokumen::class);
    }

    public function sekretariat()
    {
        return $this->belongsTo(User::class, 'sekretariat_id');
    }
}
