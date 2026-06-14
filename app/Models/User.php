<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'avatar',
        'job_title',
        'role',
        'departemen',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helper methods untuk cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSekretaris()
    {
        return $this->role === 'sekretaris';
    }

    public function isAuditor()
    {
        return $this->role === 'auditor';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    // Relasi: Sekretariat memiliki banyak petugas
    public function petugas()
    {
        return $this->belongsToMany(User::class, 'sekretariat_petugas', 'sekretariat_id', 'petugas_id');
    }

    // Relasi: Petugas milik sekretariat
    public function sekretariat()
    {
        return $this->belongsToMany(User::class, 'sekretariat_petugas', 'petugas_id', 'sekretariat_id');
    }

    // Relasi: Auditor ditugaskan ke sekretariat
    public function auditorSekretariat()
    {
        return $this->belongsToMany(User::class, 'auditor_sekretariat', 'auditor_id', 'sekretariat_id');
    }

    // Relasi: Sekretariat yang diaudit oleh auditor
    public function sekretariatAudit()
    {
        return $this->belongsToMany(User::class, 'auditor_sekretariat', 'sekretariat_id', 'auditor_id');
    }
}
