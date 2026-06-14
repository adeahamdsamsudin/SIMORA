<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Riwayat;
use App\Models\Temuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuditorController extends Controller
{
    /**
     * Daftar dokumen yang siap diaudit (status: terverifikasi)
     */
    public function dokumenAudit()
    {
        $dokumen = Dokumen::where('status', 'terverifikasi')
            ->with(['petugas', 'pic', 'pengajuan'])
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
            'temuan.auditor',
            'riwayat.user',
        ])->findOrFail($id);

        return view('auditor.dokumen-audit.show', compact('dokumen'));
    }

    /**
     * Form buat temuan untuk dokumen tertentu
     */
    public function formTemuan(int $id)
    {
        $dokumen = Dokumen::with(['petugas', 'pic'])->findOrFail($id);
        return view('auditor.temuan.form', compact('dokumen'));
    }

    /**
     * Simpan temuan — ubah status dokumen jadi 'temuan'
     */
    public function storeTemuan(Request $request, int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'catatan_temuan'  => 'required|string',
            'lokasi_temuan'   => 'nullable|string|max:255',
            'foto_temuan'     => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_temuan')) {
            $fotoPath = $request->file('foto_temuan')->store('temuan', 'public');
        }

        // Simpan temuan
        Temuan::create([
            'dokumen_id'     => $dokumen->id,
            'sekretariat_id' => $dokumen->pic_id,
            'auditor_id'     => Auth::id(),
            'lokasi_temuan'  => $request->lokasi_temuan,
            'catatan_temuan' => $request->catatan_temuan,
            'foto_temuan'    => $fotoPath,
            'status'         => 'open',
            'status_perbaikan' => 'belum',
        ]);

        // Ubah status dokumen jadi 'temuan'
        $dokumen->status = 'temuan';
        $dokumen->auditor_id = Auth::id();
        $dokumen->save();

        // Simpan riwayat
        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'temuan',
            'keterangan' => 'Auditor membuat temuan: ' . substr($request->catatan_temuan, 0, 100),
        ]);

        return redirect()
            ->route('auditor.dokumen-audit')
            ->with('success', 'Temuan berhasil dicatat. Dokumen dikembalikan ke sekretariat untuk diperbaiki.');
    }

    /**
     * Daftar semua temuan (Data Temuan)
     */
    public function dataTemuan()
    {
        $temuan = Temuan::with(['dokumen.pic', 'dokumen.petugas', 'auditor'])
            ->where('auditor_id', Auth::id())
            ->latest()
            ->get();

        return view('auditor.temuan.index', compact('temuan'));
    }

    /**
     * Tutup / selesaikan dokumen audit (status = closed)
     */
    public function closeDokumen(int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $dokumen->status = 'closed';
        $dokumen->auditor_id = Auth::id();
        $dokumen->save();

        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'closed',
            'keterangan' => 'Auditor menutup dokumen — proses audit selesai',
        ]);

        return redirect()
            ->route('auditor.dokumen-audit')
            ->with('success', 'Dokumen berhasil di-close. Proses audit selesai.');
    }

    // Halaman Riwayat Dokumen untuk Auditor
    public function riwayatIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $auditorId = Auth::id();

        $query = Dokumen::where(function($q) use ($auditorId) {
                $q->where('auditor_id', $auditorId)
                  ->orWhereHas('temuan', function($t) use ($auditorId) {
                      $t->where('auditor_id', $auditorId);
                  });
            })
            ->with(['petugas', 'pic', 'pengajuan', 'riwayat.user']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('no_rekaman', 'like', "%{$search}%")
                  ->orWhere('nama_rekaman', 'like', "%{$search}%")
                  ->orWhere('lokasi_gedung', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $dokumen = $query->orderBy('updated_at', 'desc')->get();

        return view('auditor.riwayat.index', compact('dokumen', 'search', 'status'));
    }

    /**
     * Setujui perbaikan temuan (ACC)
     */
    public function accTemuan(int $temuanId)
    {
        $temuan = Temuan::with('dokumen')->findOrFail($temuanId);

        $temuan->status = 'closed';
        $temuan->save();

        $dokumen = $temuan->dokumen;

        // Cek apakah semua temuan lain pada dokumen ini sudah closed
        $masihAda = Temuan::where('dokumen_id', $dokumen->id)
            ->where('status', 'open')
            ->exists();

        if (!$masihAda) {
            // Jika semua temuan sudah closed, ubah status dokumen menjadi 'terverifikasi'
            // sehingga bisa diperiksa/diaudit lagi atau ditutup total
            $dokumen->status = 'terverifikasi';
            $dokumen->save();
        }

        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'acc_temuan',
            'keterangan' => 'Auditor menyetujui perbaikan untuk temuan #' . $temuanId,
        ]);

        return redirect()
            ->route('auditor.data-temuan')
            ->with('success', 'Perbaikan temuan berhasil disetujui (ACC).');
    }

    /**
     * Tolak perbaikan temuan
     */
    public function tolakTemuan(Request $request, int $temuanId)
    {
        $temuan = Temuan::with('dokumen')->findOrFail($temuanId);

        $request->validate([
            'catatan_penolakan' => 'required|string',
        ]);

        // Kembalikan status perbaikan ke 'ditolak' dan status ke 'open'
        $temuan->status_perbaikan = 'ditolak';
        $temuan->status = 'open';
        
        // Append catatan penolakan ke catatan temuan atau perbarui
        $temuan->catatan_temuan = $temuan->catatan_temuan . "\n\n(DITOLAK oleh Auditor: " . $request->catatan_penolakan . ")";
        $temuan->save();

        $dokumen = $temuan->dokumen;
        // Dokumen tetap berstatus 'temuan'
        $dokumen->status = 'temuan';
        $dokumen->save();

        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'tolak_perbaikan',
            'keterangan' => 'Auditor menolak perbaikan temuan #' . $temuanId . '. Alasan: ' . $request->catatan_penolakan,
        ]);

        return redirect()
            ->route('auditor.data-temuan')
            ->with('success', 'Perbaikan temuan ditolak. Dokumen dikembalikan ke sekretariat untuk diperbaiki ulang.');
    }
}
