<?php

namespace App\Http\Controllers;

use App\Models\AuditFisik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuditFisikController extends Controller
{
    /**
     * Tampilkan riwayat audit fisik oleh Auditor
     */
    public function auditorIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = AuditFisik::where('auditor_id', Auth::id())
            ->with(['sekretariat', 'auditor']);

        if ($search) {
            $query->where('keterangan', 'like', "%{$search}%");
        }

        if ($status) {
            $query->where('status', $status);
        }

        $auditFisikList = $query->latest()->get();

        return view('auditor.audit-fisik.index', compact('auditFisikList', 'search', 'status'));
    }

    /**
     * Form audit fisik baru oleh Auditor
     */
    public function create()
    {
        $sekretariatList = User::where('role', 'sekretaris')->get();
        return view('auditor.audit-fisik.create', compact('sekretariatList'));
    }

    /**
     * Simpan audit fisik baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'sekretariat_id' => 'required|exists:users,id',
            'keterangan'     => 'required|string',
            'foto'           => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('audit_fisik', 'public');
        }

        AuditFisik::create([
            'auditor_id'     => Auth::id(),
            'sekretariat_id' => $request->sekretariat_id,
            'keterangan'     => $request->keterangan,
            'foto'           => $fotoPath,
            'status'         => 'pending',
        ]);

        return redirect()->route('auditor.audit-fisik')
            ->with('success', 'Audit fisik berhasil ditugaskan ke Sekretariat.');
    }

    /**
     * Tampilkan penugasan audit fisik ke Sekretariat
     */
    public function sekretariatIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = AuditFisik::where('sekretariat_id', Auth::id())
            ->with(['sekretariat', 'auditor']);

        if ($search) {
            $query->where('keterangan', 'like', "%{$search}%");
        }

        if ($status) {
            $query->where('status', $status);
        }

        $auditFisikList = $query->latest()->get();

        return view('sekretariat.audit-fisik.index', compact('auditFisikList', 'search', 'status'));
    }

    /**
     * Tandai audit fisik selesai oleh Sekretariat
     */
    public function markAsDone(Request $request, int $id)
    {
        $auditFisik = AuditFisik::where('sekretariat_id', Auth::id())->findOrFail($id);

        $request->validate([
            'keterangan_perbaikan' => 'required|string',
            'foto_perbaikan'       => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_perbaikan')) {
            $fotoPath = $request->file('foto_perbaikan')->store('audit_fisik_perbaikan', 'public');
        }

        $auditFisik->status = 'done';
        $auditFisik->keterangan_perbaikan = $request->keterangan_perbaikan;
        $auditFisik->foto_perbaikan = $fotoPath;
        $auditFisik->save();

        return redirect()->route('sekretariat.audit-fisik')
            ->with('success', 'Tugas audit fisik berhasil ditandai selesai.');
    }

    /**
     * Setujui perbaikan audit fisik (ACC)
     */
    public function acc(Request $request, int $id)
    {
        $auditFisik = AuditFisik::where('auditor_id', Auth::id())->findOrFail($id);

        $auditFisik->status = 'disetujui';
        $auditFisik->catatan_auditor = $request->input('catatan_auditor') ?? 'Disetujui oleh Auditor';
        $auditFisik->save();

        return redirect()->route('auditor.audit-fisik')
            ->with('success', 'Perbaikan audit fisik berhasil disetujui (ACC).');
    }

    /**
     * Tolak perbaikan audit fisik
     */
    public function tolak(Request $request, int $id)
    {
        $auditFisik = AuditFisik::where('auditor_id', Auth::id())->findOrFail($id);

        $request->validate([
            'catatan_auditor' => 'required|string',
        ]);

        $auditFisik->status = 'ditolak';
        $auditFisik->catatan_auditor = $request->catatan_auditor;
        $auditFisik->save();

        return redirect()->route('auditor.audit-fisik')
            ->with('success', 'Perbaikan audit fisik ditolak. Dikembalikan ke Sekretariat untuk perbaikan ulang.');
    }
}
