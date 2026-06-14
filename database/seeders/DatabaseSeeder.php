<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Buat Admin
        $admin = User::create([
            'username' => 'admin',
            'name' => 'Admin SIMORA',
            'email' => 'admin@simora.com',
            'password' => Hash::make('password'),
            'job_title' => 'System Administrator',
            'departemen' => 'IT Department',
            'role' => 'admin',
        ]);

        // 2. Buat Sekretariat (DEDDY SOBANDI) - username 715111
        $sekretariat = User::create([
            'username' => '715111',
            'name' => 'DEDDY SOBANDI',
            'email' => 'deddy.sobandi@simora.com',
            'password' => Hash::make('password'),
            'job_title' => 'MGR AREA BEKASI KARAWANG',
            'departemen' => 'Area Bekasi Karawang',
            'role' => 'sekretaris',
        ]);

        // 3. Buat Petugas (ADE AHMAD SAMSUDIN) - username 22024281
        $petugas = User::create([
            'username' => '22024281',
            'name' => 'ADE AHMAD SAMSUDIN',
            'email' => 'ade.ahmad@simora.com',
            'password' => Hash::make('password'),
            'job_title' => 'STAFF ADMIN SUPPORT',
            'departemen' => 'Area Bekasi Karawang',
            'role' => 'user',
        ]);

        // 4. Buat Auditor
        $auditor = User::create([
            'username' => 'auditor1',
            'name' => 'Auditor SIMORA',
            'email' => 'auditor@simora.com',
            'password' => Hash::make('password'),
            'job_title' => 'Internal Auditor',
            'departemen' => 'Audit Internal',
            'role' => 'auditor',
        ]);

        // 5. Hubungkan Petugas ke Sekretariat
        DB::table('sekretariat_petugas')->insert([
            'sekretariat_id' => $sekretariat->id,
            'petugas_id' => $petugas->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Hubungkan Auditor ke Sekretariat
        DB::table('auditor_sekretariat')->insert([
            'auditor_id' => $auditor->id,
            'sekretariat_id' => $sekretariat->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
