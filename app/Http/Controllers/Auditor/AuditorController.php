<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;

class AuditorController extends Controller
{
    /**
     * Daftar dokumen yang siap diaudit
     */
    public function dokumenAudit()
    {
        $dokumen = Dokumen::where('status', 'terverifikasi')
            ->with([
                'petugas',
                'pic',
                'pengajuan'
            ])
            ->latest()
            ->get();

        return view('auditor.dokumen-audit.index', compact('dokumen'));
    }

    /**
     * Detail dokumen audit
     */
    public function showDokumenAudit(int $id)
    {
        $dokumen = Dokumen::with([
            'petugas',
            'pic',
            'pengajuan',
            'temuan',
        ])->findOrFail($id);

        return view('auditor.dokumen-audit.show', compact('dokumen'));
    }
}
