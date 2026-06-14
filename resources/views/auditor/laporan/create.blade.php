@extends('layouts.app')

@section('title', 'Kirim Laporan Hasil Audit')
@section('header', 'Kirim Laporan Hasil Audit')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md p-6">
    <div class="mb-6 border-b border-slate-100 pb-4">
        <h2 class="text-xl font-bold text-gray-800">Kirim Laporan Hasil Audit</h2>
        <p class="text-xs text-gray-500 mt-1">Buat penilaian hasil pemeriksaan dan kirimkan berkas laporan resmi hasil audit ke Sekretariat terkait</p>
    </div>

    <form action="{{ route('auditor.laporan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <!-- Pilih Sekretariat -->
        <div>
            <label for="sekretariat_id" class="block text-slate-700 text-xs font-semibold mb-1.5">Pilih Sekretariat (Penerima Laporan) <span class="text-red-500">*</span></label>
            <select name="sekretariat_id" id="sekretariat_id" required
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <option value="">-- Pilih Sekretariat --</option>
                @foreach($sekretariatList as $sekretaris)
                    <option value="{{ $sekretaris->id }}" {{ old('sekretariat_id') == $sekretaris->id ? 'selected' : '' }}>
                        {{ $sekretaris->name }} ({{ $sekretaris->email }})
                    </option>
                @endforeach
            </select>
            <p class="text-[10px] text-gray-400 mt-1 font-medium font-sans">Laporan ini akan langsung dikirimkan ke panel Laporan Audit Sekretariat yang dipilih.</p>
        </div>

        <!-- Pilih Dokumen Terkait (Opsional) -->
        <div>
            <label for="dokumen_id" class="block text-slate-700 text-xs font-semibold mb-1.5">Pilih Dokumen Rekaman Terkait (Opsional)</label>
            <select name="dokumen_id" id="dokumen_id"
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <option value="">-- Hubungkan Dokumen (Opsional) --</option>
                @foreach($dokumenList as $doc)
                    <option value="{{ $doc->id }}" {{ old('dokumen_id') == $doc->id ? 'selected' : '' }}>
                        {{ $doc->no_rekaman }} - {{ $doc->nama_rekaman }}
                    </option>
                @endforeach
            </select>
            <p class="text-[10px] text-gray-400 mt-1 font-medium font-sans">Pilih dokumen jika laporan hasil audit ini spesifik ditujukan untuk menilai salah satu dokumen rekaman.</p>
        </div>

        <!-- Penilaian -->
        <div>
            <label for="penilaian" class="block text-slate-700 text-xs font-semibold mb-1.5">Penilaian Hasil Audit <span class="text-red-500">*</span></label>
            <input type="text" name="penilaian" id="penilaian" value="{{ old('penilaian') }}" required
                class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition placeholder:text-gray-400"
                placeholder="Contoh: 85 / A / Sangat Baik">
            <p class="text-[10px] text-gray-400 mt-1 font-medium font-sans">Masukkan skor angka, predikat nilai, atau kesimpulan singkat penilaian.</p>
        </div>

        <!-- File Laporan -->
        <div>
            <label for="file_laporan" class="block text-slate-700 text-xs font-semibold mb-1.5">File Berkas Laporan (PDF) <span class="text-red-500">*</span></label>
            <div class="flex flex-col gap-2">
                <input type="file" name="file_laporan" id="file_laporan" accept="application/pdf" required
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer">
                <p class="text-[10px] text-gray-400 font-medium font-sans">Format: PDF (Maks. 10MB)</p>
            </div>
        </div>

        <!-- Keterangan -->
        <div>
            <label for="keterangan" class="block text-slate-700 text-xs font-semibold mb-1.5">Keterangan / Catatan Rekomendasi</label>
            <textarea name="keterangan" id="keterangan" rows="4"
                class="w-full border border-gray-200 rounded-xl p-3 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition placeholder:text-slate-400"
                placeholder="Berikan ringkasan kesimpulan atau rekomendasi perbaikan umum (opsional)...">{{ old('keterangan') }}</textarea>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('auditor.laporan') }}"
                class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl text-xs font-semibold transition cursor-pointer">
                Batal
            </a>
            <button type="submit"
                class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-semibold transition shadow-sm cursor-pointer">
                Kirim Laporan
            </button>
        </div>
    </form>
</div>
@endsection
