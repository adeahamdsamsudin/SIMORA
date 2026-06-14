<?php

namespace App\Http\Controllers\Sekretariat;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Pengajuan;
use App\Models\Riwayat;
use App\Models\Temuan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    // Tampilkan semua dokumen (Data Internal)
    public function index()
    {
        $dokumen = Dokumen::where('pic_id', Auth::id())
            ->with(['petugas', 'pic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('sekretariat.data-internal.index', compact('dokumen'));
    }

    // Form buat dokumen baru
    public function create()
    {
        $petugasList = User::where('role', 'user')->get();
        return view('sekretariat.data-internal.create', compact('petugasList'));
    }

    // Simpan dokumen baru
    public function store(Request $request)
    {
        $request->validate([
            'lokasi_gedung' => 'required',
            'nama_rekaman' => 'required',
            'level_dokumen' => 'nullable',
            'no_rekaman' => 'required|unique:dokumen,no_rekaman',
            'file_dokumen' => 'nullable|mimes:pdf|max:5120',
            'keterangan' => 'nullable',
            'status_checklist' => 'required|in:online,manual',
            'masa_retensi' => 'nullable',
            'petugas_id' => 'required|exists:users,id',
        ]);

        // Upload file dokumen
        $filePath = null;
        if ($request->hasFile('file_dokumen')) {
            $filePath = $request->file('file_dokumen')->store('dokumen', 'public');
        }

        // Jika sekretariat upload file, status = 'uploaded', jika tidak = 'proses'
        $status = $filePath ? 'uploaded' : 'proses';

        $dokumen = Dokumen::create([
            'lokasi_gedung' => $request->lokasi_gedung,
            'nama_rekaman' => $request->nama_rekaman,
            'level_dokumen' => $request->level_dokumen,
            'no_rekaman' => $request->no_rekaman,
            'file_dokumen' => $filePath,
            'keterangan' => $request->keterangan,
            'status' => $status, // pakai logika di atas
            'status_checklist' => $request->status_checklist,
            'masa_retensi' => $request->masa_retensi,
            'pic_id' => Auth::id(),
            'petugas_id' => $request->petugas_id,
        ]);

        // Simpan riwayat
        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id' => Auth::id(),
            'aksi' => 'buat',
            'keterangan' => 'Membuat dokumen baru',
        ]);

        return redirect()->route('sekretariat.data-internal')
            ->with('success', 'Dokumen berhasil dibuat');
    }

    // Lihat detail dokumen
    public function show(int $id)
    {
        $dokumen = Dokumen::with(['petugas', 'pic', 'temuan', 'riwayat.user'])->findOrFail($id);
        return view('sekretariat.data-internal.show', compact('dokumen'));
    }

    // Form edit dokumen
    public function edit(int $id)
    {
        $dokumen = Dokumen::findOrFail($id);
        $petugasList = User::where('role', 'user')->get();
        return view('sekretariat.data-internal.edit', compact('dokumen', 'petugasList'));
    }

    // Update dokumen
    public function update(Request $request, int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'lokasi_gedung' => 'required',
            'nama_rekaman' => 'required',
            'level_dokumen' => 'nullable',
            'no_rekaman' => 'required|unique:dokumen,no_rekaman,' . $id,
            'file_dokumen' => 'nullable|mimes:pdf|max:5120',
            'keterangan' => 'nullable',
            'status_checklist' => 'required|in:online,manual',
            'masa_retensi' => 'nullable',
            'petugas_id' => 'required|exists:users,id',
        ]);

        $statusBerubah = false;

        // Upload file baru jika ada
        if ($request->hasFile('file_dokumen')) {
            if ($dokumen->file_dokumen) {
                Storage::disk('public')->delete($dokumen->file_dokumen);
            }
            $dokumen->file_dokumen = $request->file('file_dokumen')->store('dokumen', 'public');

            // Jika sekretariat upload file, status berubah menjadi 'uploaded'
            // (baik dari status proses, uploaded, maupun diajukan)
            if ($dokumen->status == 'proses' || $dokumen->status == 'uploaded' || $dokumen->status == 'diajukan') {
                $dokumen->status = 'uploaded';
                $statusBerubah = true;
            }
        }

        $dokumen->lokasi_gedung = $request->lokasi_gedung;
        $dokumen->nama_rekaman = $request->nama_rekaman;
        $dokumen->level_dokumen = $request->level_dokumen;
        $dokumen->no_rekaman = $request->no_rekaman;
        $dokumen->keterangan = $request->keterangan;
        $dokumen->status_checklist = $request->status_checklist;
        $dokumen->masa_retensi = $request->masa_retensi;
        $dokumen->petugas_id = $request->petugas_id;
        $dokumen->save();

        // Simpan riwayat
        $keteranganRiwayat = $statusBerubah
            ? 'Mengupdate dokumen (status berubah menjadi uploaded)'
            : 'Mengupdate dokumen';

        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id' => Auth::id(),
            'aksi' => 'edit',
            'keterangan' => $keteranganRiwayat,
        ]);

        $message = $statusBerubah
            ? 'Dokumen berhasil diupdate. Status berubah menjadi uploaded.'
            : 'Dokumen berhasil diupdate';

        return redirect()->route('sekretariat.data-internal')
            ->with('success', $message);
    }


    // Upload file dari petugas (status berubah jadi uploaded)
    public function uploadFilePetugas(Request $request, int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'file_upload_petugas' => 'required|mimes:pdf|max:5120',
            'keterangan_petugas' => 'nullable',
        ]);

        // Upload file
        if ($request->hasFile('file_upload_petugas')) {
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

        return redirect()->route('sekretariat.data-internal')
            ->with('success', 'Dokumen berhasil diupload petugas');
    }


    // Daftar pengajuan (index)
    public function pengajuanIndex()
    {
        $dokumen = Dokumen::where('pic_id', Auth::id())
            ->where('status', 'diajukan')
            ->with(['petugas', 'pic', 'pengajuan'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('sekretariat.pengajuan.index', compact('dokumen'));
    }

    // Daftar temuan (index)
    public function temuanIndex()
    {
        $dokumen = Dokumen::where('pic_id', Auth::id())
            ->where('status', 'temuan')
            ->with(['petugas', 'pic', 'pengajuan', 'temuan.auditor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('sekretariat.temuan.index', compact('dokumen'));
    }

    // Halaman Riwayat Dokumen untuk Sekretariat
    public function riwayatIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Dokumen::where('pic_id', Auth::id())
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

        return view('sekretariat.riwayat.index', compact('dokumen', 'search', 'status'));
    }

    // Form pengajuan
    public function formPengajuan(int $id)
    {
        $dokumen = Dokumen::with('petugas')->findOrFail($id);
        return view('sekretariat.pengajuan.form', compact('dokumen'));
    }

    // Simpan pengajuan
    public function storePengajuan(Request $request, int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $request->validate([
            'file_pengajuan' => 'required|mimes:pdf|max:5120',
            'keterangan' => 'nullable|string',
        ]);

        // Upload file
        $filePath = $request->file('file_pengajuan')->store('pengajuan', 'public');

        // Simpan ke tabel pengajuan
        Pengajuan::create([
            'dokumen_id' => $dokumen->id,
            'sekretariat_id' => Auth::id(),
            'file_pengajuan' => $filePath,
            'keterangan' => $request->keterangan,
            'status' => 'pending',
        ]);

        // Update status dokumen dan file_dokumen
        $dokumen->status = 'diajukan';
        if (!$dokumen->file_dokumen) {
            $dokumen->file_dokumen = $filePath;
        }
        $dokumen->save();

        // Simpan riwayat
        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id' => Auth::id(),
            'aksi' => 'pengajuan',
            'keterangan' => 'Mengajukan dokumen ke auditor',
        ]);

        return redirect()->route('sekretariat.data-internal')
            ->with('success', 'Pengajuan berhasil dikirim ke auditor');
    }



    // Form edit pengajuan (upload ulang)
    public function editPengajuan(int $id)
    {
        $dokumen = Dokumen::with(['petugas', 'pengajuan'])->findOrFail($id);
        $pengajuan = $dokumen->pengajuan->first();

        return view('sekretariat.pengajuan.edit', compact('dokumen', 'pengajuan'));
    }

    // Update pengajuan (upload ulang file)
    public function updatePengajuan(Request $request, int $id)
    {
        $dokumen = Dokumen::findOrFail($id);
        $pengajuan = $dokumen->pengajuan->first();

        if (!$pengajuan) {
            return redirect()->route('sekretariat.data-internal')
                ->with('error', 'Data pengajuan tidak ditemukan');
        }

        $request->validate([
            'file_pengajuan' => 'nullable|mimes:pdf|max:5120',
            'keterangan' => 'nullable|string',
        ]);

        // Upload file baru jika ada
        if ($request->hasFile('file_pengajuan')) {
            // Hapus file lama
            if ($pengajuan->file_pengajuan) {
                Storage::disk('public')->delete($pengajuan->file_pengajuan);
            }
            $filePath = $request->file('file_pengajuan')->store('pengajuan', 'public');
            $pengajuan->file_pengajuan = $filePath;
            // Sinkronkan ke file_dokumen agar tidak kosong di Data Internal
            $dokumen->file_dokumen = $filePath;
        }

        // Update keterangan
        if ($request->filled('keterangan')) {
            $pengajuan->keterangan = $request->keterangan;
        }

        $pengajuan->save();

        // Ubah status dokumen menjadi uploaded
        $dokumen->status = 'uploaded';
        // Sinkronkan file jika belum terisi
        if (!$dokumen->file_dokumen && $pengajuan->file_pengajuan) {
            $dokumen->file_dokumen = $pengajuan->file_pengajuan;
        }
        $dokumen->save();

        // Simpan riwayat
        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id' => Auth::id(),
            'aksi' => 'update_pengajuan',
            'keterangan' => 'Memperbarui file pengajuan',
        ]);

        return redirect()->route('sekretariat.data-internal')
            ->with('success', 'Pengajuan berhasil diperbarui');
    }

    // Verifikasi dokumen (status jadi terverifikasi, siap ke auditor)
    public function verifikasi(int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        $dokumen->status = 'terverifikasi';
        $dokumen->save();

        // HAPUS riwayat di sini (tidak perlu dicatat)

        return redirect()->route('sekretariat.data-internal')
            ->with('success', 'Dokumen berhasil diverifikasi');
    }

    // Hapus dokumen
    public function destroy(int $id)
    {
        $dokumen = Dokumen::findOrFail($id);

        // Hapus file-file terkait
        if ($dokumen->file_dokumen) {
            Storage::disk('public')->delete($dokumen->file_dokumen);
        }
        if ($dokumen->file_upload_petugas) {
            Storage::disk('public')->delete($dokumen->file_upload_petugas);
        }
        if ($dokumen->file_perbaikan) {
            Storage::disk('public')->delete($dokumen->file_perbaikan);
        }

        $dokumen->delete();

        return redirect()->route('sekretariat.data-internal')
            ->with('success', 'Dokumen berhasil dihapus');
    }

    // Detail pengajuan dengan temuan
    public function showPengajuan(int $id)
    {
        $dokumen = Dokumen::with(['petugas', 'pic', 'pengajuan', 'temuan.auditor'])->findOrFail($id);
        return view('sekretariat.pengajuan.show', compact('dokumen'));
    }

    // Form perbaikan temuan
    public function formPerbaikanTemuan(int $temuanId)
    {
        $temuan = Temuan::with(['dokumen.pic', 'auditor'])->findOrFail($temuanId);
        return view('sekretariat.temuan.perbaikan', compact('temuan'));
    }

    // Simpan perbaikan temuan
    public function perbaikiTemuan(Request $request, int $temuanId)
    {
        $temuan = Temuan::with('dokumen')->findOrFail($temuanId);

        $request->validate([
            'keterangan_perbaikan'      => 'required|string',
            'foto_perbaikan_sekretariat' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'file_perbaikan'            => 'nullable|mimes:pdf|max:5120',
        ]);

        $dokumen = $temuan->dokumen;

        // Upload berkas perbaikan PDF jika ada
        if ($request->hasFile('file_perbaikan')) {
            $filePath = $request->file('file_perbaikan')->store('perbaikan', 'public');
            $dokumen->file_perbaikan = $filePath;
            $dokumen->file_dokumen = $filePath;
        }

        // Upload foto perbaikan jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_perbaikan_sekretariat')) {
            $fotoPath = $request->file('foto_perbaikan_sekretariat')->store('perbaikan', 'public');
        }

        // Update temuan
        $temuan->status_perbaikan          = 'sudah';
        $temuan->keterangan_perbaikan      = $request->keterangan_perbaikan;
        $temuan->foto_perbaikan_sekretariat = $fotoPath;
        $temuan->diperbaiki_at             = now();
        $temuan->status                    = 'open'; // Keep 'open' so auditor can verify
        $temuan->save();

        $dokumen->save();

        // Simpan riwayat
        Riwayat::create([
            'dokumen_id' => $dokumen->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'perbaikan_temuan',
            'keterangan' => 'Sekretariat memperbaiki temuan #' . $temuan->id,
        ]);

        return redirect()->route('sekretariat.temuan')
            ->with('success', 'Perbaikan temuan berhasil dikirim ke auditor.');
    }
}
