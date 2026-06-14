<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    protected $table = 'riwayat';

    protected $fillable = [
        'dokumen_id',
        'user_id',
        'aksi',
        'keterangan',
    ];

    // Relasi ke dokumen
    public function dokumen()
    {
        return $this->belongsTo(Dokumen::class);
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
