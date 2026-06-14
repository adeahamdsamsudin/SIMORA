@extends('layouts.app')

@section('title', 'Buat Temuan')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Back --}}
    <a href="{{ route('auditor.dokumen-audit.show', $dokumen->id) }}"
       class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 text-sm mb-5 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Detail Dokumen
    </a>

    {{-- Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-4">
        <div class="px-6 py-4 border-b border-slate-100" style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-amber-900">Buat Laporan Temuan</h2>
                    <p class="text-xs text-amber-700 mt-0.5">Temuan akan dikirim ke sekretariat untuk diperbaiki</p>
                </div>
            </div>
        </div>

        {{-- Info Dokumen --}}
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-100">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wide">No. Rekaman</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $dokumen->no_rekaman }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wide">Nama Rekaman</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $dokumen->nama_rekaman }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wide">Lokasi Gedung</p>
                    <p class="text-sm text-slate-600 mt-0.5">{{ $dokumen->lokasi_gedung }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium uppercase tracking-wide">PIC / Sekretariat</p>
                    <p class="text-sm text-slate-600 mt-0.5">{{ $dokumen->pic->name ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('auditor.temuan.store', $dokumen->id) }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Catatan Temuan <span class="text-red-500">*</span>
                </label>
                <textarea name="catatan_temuan" rows="4"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 text-sm text-slate-700 transition outline-none resize-none"
                    placeholder="Deskripsikan temuan yang ditemukan saat audit...">{{ old('catatan_temuan') }}</textarea>
                @error('catatan_temuan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Lokasi Temuan</label>
                <input type="text" name="lokasi_temuan" value="{{ old('lokasi_temuan', $dokumen->lokasi_gedung) }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 text-sm text-slate-700 transition outline-none"
                    placeholder="Contoh: Lantai 2, Ruang Arsip A">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Foto Bukti Temuan
                    <span class="text-slate-400 font-normal text-xs ml-1">(opsional, maks. 5MB)</span>
                </label>
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-amber-300 transition cursor-pointer" onclick="document.getElementById('foto_temuan').click()">
                    <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm text-slate-400">Klik untuk upload foto atau drag & drop</p>
                    <p class="text-xs text-slate-300 mt-1">PNG, JPG, JPEG — maks 5MB</p>
                    <input type="file" id="foto_temuan" name="foto_temuan" accept="image/*" class="hidden"
                           onchange="showPreview(this)">
                </div>
                <div id="preview-wrapper" class="hidden mt-3">
                    <img id="foto-preview" src="" alt="Preview" class="rounded-xl max-h-48 object-cover border border-slate-200">
                    <p id="preview-name" class="text-xs text-slate-400 mt-1"></p>
                </div>
                @error('foto_temuan')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alert Info --}}
            <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-amber-700">Setelah temuan dibuat, status dokumen akan berubah menjadi <strong>"Temuan"</strong> dan sekretariat akan diberitahu untuk melakukan perbaikan.</p>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('auditor.dokumen-audit.show', $dokumen->id) }}"
                   class="flex-1 py-3 rounded-xl border border-slate-200 text-slate-600 text-sm font-semibold text-center hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-3 rounded-xl text-white text-sm font-semibold transition"
                    style="background: linear-gradient(135deg, #f59e0b, #d97706);"
                    onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                    Kirim Temuan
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
