<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    // Tampilkan dokumen yang ditugaskan ke petugas
    public function index()
    {
        $dokumen = Dokumen::where('petugas_id', Auth::id())
            ->with(['pic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.dokumen.index', compact('dokumen'));
    }

    // Form upload dokumen
    public function upload(int $id)
    {
        $dokumen = Dokumen::where('petugas_id', Auth::id())
            ->findOrFail($id);

        return view('petugas.dokumen.upload', compact('dokumen'));
    }

    // Proses upload dokumen
    public function storeUpload(Request $request, int $id)
    {
        $dokumen = Dokumen::where('petugas_id', Auth::id())
            ->findOrFail($id);

        $request->validate([
            'file_upload_petugas' => 'required|mimes:pdf|max:5120',
            'keterangan_petugas' => 'nullable|string',
        ]);

        // Upload file
        if ($request->hasFile('file_upload_petugas')) {
            // Hapus file lama jika ada
            if ($dokumen->file_upload_petugas) {
                Storage::disk('public')->delete($dokumen->file_upload_petugas);
            }

            $filePath = $request->file('file_upload_petugas')->store('uploads/petugas', 'public');
            $dokumen->file_upload_petugas = $filePath;
        }

        $dokumen->keterangan_petugas = $request->keterangan_petugas;
        $dokumen->status = 'uploaded';
        $dokumen->save();

        // Simpan riwayat
        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id' => Auth::id(),
            'aksi' => 'upload_petugas',
            'keterangan' => 'Petugas mengupload dokumen',
        ]);

        return redirect()->route('petugas.dokumen')
            ->with('success', 'Dokumen berhasil diupload');
    }

    // Lihat detail dokumen
    public function show(int $id)
    {
        $dokumen = Dokumen::where('petugas_id', Auth::id())
            ->with(['pic'])
            ->findOrFail($id);

        $pdfUrl = null;
        if ($dokumen->file_upload_petugas) {
            $pdfUrl = Storage::url($dokumen->file_upload_petugas);
        }

        return view('petugas.dokumen.show', compact('dokumen', 'pdfUrl'));
    }
}
