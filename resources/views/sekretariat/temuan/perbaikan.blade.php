@extends('layouts.app')

@section('title', 'Perbaiki Temuan')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('sekretariat.temuan') }}"
       class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 text-sm mb-5 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Temuan
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-100" style="background: linear-gradient(135deg, #fef2f2, #fee2e2);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-500 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-red-900">Form Perbaikan Temuan</h2>
                    <p class="text-xs text-red-600 mt-0.5">Isi keterangan dan bukti foto perbaikan</p>
                </div>
            </div>
        </div>

        {{-- Temuan Detail --}}
        <div class="px-6 py-4 bg-red-50 border-b border-red-100">
            <p class="text-xs text-red-500 font-semibold uppercase tracking-wide mb-2">Detail Temuan dari Auditor</p>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <p class="text-xs text-slate-400">Dokumen</p>
                    <p class="text-sm font-semibold text-slate-700">{{ $temuan->dokumen->nama_rekaman ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">No. Rekaman</p>
                    <p class="text-sm font-semibold text-slate-700">{{ $temuan->dokumen->no_rekaman ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Dicatat oleh Auditor</p>
                    <p class="text-sm font-semibold text-slate-700">{{ $temuan->auditor->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Tanggal Temuan</p>
                    <p class="text-sm font-semibold text-slate-700">{{ $temuan->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="bg-white border border-red-200 rounded-xl p-4">
                <p class="text-xs font-semibold text-red-600 mb-1">Catatan Temuan:</p>
                <p class="text-sm text-red-900">{{ $temuan->catatan_temuan }}</p>
                @if($temuan->lokasi_temuan)
                <p class="text-xs text-red-400 mt-1">📍 {{ $temuan->lokasi_temuan }}</p>
                @endif
            </div>

            @if($temuan->foto_temuan)
            <div class="mt-3">
                <p class="text-xs text-red-500 font-medium mb-1.5">Foto Bukti Temuan:</p>
                <img src="{{ Storage::url($temuan->foto_temuan) }}" alt="Foto Temuan"
                     class="rounded-xl max-h-40 object-cover border border-red-200">
            </div>
            @endif
        </div>

        {{-- Form Perbaikan --}}
        <form action="{{ route('sekretariat.temuan.store-perbaikan', $temuan->id) }}" method="POST"
              enctype="multipart/form-data" class="px-6 py-5 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Keterangan Perbaikan <span class="text-red-500">*</span>
                </label>
                <textarea name="keterangan_perbaikan" rows="4"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 text-sm text-slate-700 transition outline-none resize-none"
                    placeholder="Jelaskan perbaikan yang sudah dilakukan...">{{ old('keterangan_perbaikan') }}</textarea>
                @error('keterangan_perbaikan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Upload Berkas Perbaikan Baru (PDF)
                    <span class="text-slate-400 font-normal text-xs ml-1">(opsional, maks. 5MB)</span>
                </label>
                <input type="file" name="file_perbaikan" accept=".pdf"
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-100 transition">
                <p class="text-[10px] text-slate-400 mt-1">Unggah berkas PDF baru untuk menggantikan berkas lama jika diperlukan.</p>
                @error('file_perbaikan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Foto Bukti Perbaikan
                    <span class="text-slate-400 font-normal text-xs ml-1">(opsional, maks. 5MB)</span>
                </label>
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-indigo-300 transition cursor-pointer"
                     onclick="document.getElementById('foto_perbaikan').click()">
                    <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm text-slate-400">Klik untuk upload foto perbaikan</p>
                    <p class="text-xs text-slate-300 mt-1">PNG, JPG, JPEG — maks 5MB</p>
                    <input type="file" id="foto_perbaikan" name="foto_perbaikan_sekretariat" accept="image/*" class="hidden"
                           onchange="showPreview(this)">
                </div>
                <div id="preview-wrapper" class="hidden mt-3">
                    <img id="foto-preview" src="" alt="Preview" class="rounded-xl max-h-48 object-cover border border-slate-200">
                    <p id="preview-name" class="text-xs text-slate-400 mt-1"></p>
                </div>
                @error('foto_perbaikan_sekretariat')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Info --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-blue-700">Setelah semua temuan diperbaiki, status dokumen akan otomatis kembali ke <strong>"Terverifikasi"</strong> dan siap diaudit ulang oleh auditor.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('sekretariat.temuan') }}"
                   class="flex-1 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold text-center hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-3 rounded-xl text-white text-sm font-semibold transition"
                    style="background: linear-gradient(135deg, #10b981, #059669);">
                    Kirim Perbaikan
                </button>
            </div>
        </form>
    </div>
</div>

@section('scripts')
<script>
function showPreview(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('foto-preview').src = e.target.result;
            document.getElementById('preview-name').textContent = input.files[0].name;
            document.getElementById('preview-wrapper').classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
@endsection
