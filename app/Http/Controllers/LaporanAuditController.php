<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\LaporanAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanAuditController extends Controller
{
    /**
     * Tampilkan daftar laporan audit oleh Auditor
     */
    public function auditorIndex(Request $request)
    {
        $search = $request->input('search');

        $query = LaporanAudit::where('auditor_id', Auth::id())
            ->with(['dokumen', 'sekretariat']);

        if ($search) {
            $query->whereHas('dokumen', function ($q) use ($search) {
                $q->where('no_rekaman', 'like', "%{$search}%")
                  ->orWhere('nama_rekaman', 'like', "%{$search}%");
            })->orWhere('penilaian', 'like', "%{$search}%");
        }

        $laporanList = $query->latest()->get();

        return view('auditor.laporan.index', compact('laporanList', 'search'));
    }

    /**
     * Tampilkan form pembuatan laporan audit oleh Auditor
     */
    public function create()
    {
        $sekretariatList = \App\Models\User::where('role', 'sekretaris')->get();
        $dokumenList = Dokumen::latest()->get();

        return view('auditor.laporan.create', compact('sekretariatList', 'dokumenList'));
    }

    /**
     * Simpan laporan audit baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'sekretariat_id' => 'required|exists:users,id',
            'dokumen_id'     => 'nullable|exists:dokumen,id',
            'penilaian'      => 'required|string|max:255',
            'file_laporan'   => 'required|file|mimes:pdf|max:10240', // Maks 10MB PDF
            'keterangan'     => 'nullable|string',
        ]);

        $filePath = null;
        if ($request->hasFile('file_laporan')) {
            $filePath = $request->file('file_laporan')->store('laporan_audit', 'public');
        }

        LaporanAudit::create([
            'auditor_id'     => Auth::id(),
            'sekretariat_id' => $request->sekretariat_id,
            'dokumen_id'     => $request->dokumen_id,
            'penilaian'      => $request->penilaian,
            'file_laporan'   => $filePath,
            'keterangan'     => $request->keterangan,
        ]);

        return redirect()->route('auditor.laporan')
            ->with('success', 'Laporan hasil audit berhasil dikirim ke Sekretariat.');
    }

    /**
     * Tampilkan daftar laporan audit yang diterima Sekretariat
     */
    public function sekretariatIndex(Request $request)
    {
        $search = $request->input('search');

        $query = LaporanAudit::where('sekretariat_id', Auth::id())
            ->with(['dokumen', 'auditor']);

        if ($search) {
            $query->whereHas('dokumen', function ($q) use ($search) {
                $q->where('no_rekaman', 'like', "%{$search}%")
                  ->orWhere('nama_rekaman', 'like', "%{$search}%");
            })->orWhere('penilaian', 'like', "%{$search}%");
        }

        $laporanList = $query->latest()->get();

        return view('sekretariat.laporan.index', compact('laporanList', 'search'));
    }
}
