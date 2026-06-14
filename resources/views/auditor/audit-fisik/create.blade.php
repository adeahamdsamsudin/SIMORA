@extends('layouts.app')

@section('title', 'Catat Audit Fisik')
@section('header', 'Catat Audit Fisik')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('auditor.audit-fisik') }}"
       class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-700 text-sm mb-5 transition font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar
    </a>

    <div class="bg-white rounded-2xl shadow-md border border-slate-100 overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 100-4 2 2 0 000 4zM2 17v-.172a2 2 0 01.586-1.414l.828-.828A2 2 0 004 13.344V12a4 4 0 018 0v1.344a2 2 0 00.586 1.414l.828.828A2 2 0 0114 16.828V17a2 2 0 01-2 2H4a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-gray-800 text-base">Form Audit Fisik</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Catat temuan pemeriksaan fisik dan tugaskan Sekretariat untuk menindaklanjuti</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('auditor.audit-fisik.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <!-- Pilih Sekretariat -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Tugaskan Ke (Sekretariat) <span class="text-red-500">*</span>
                </label>
                <select name="sekretariat_id" class="w-full border border-gray-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-100 transition" required>
                    <option value="">-- Pilih Penerima Tugas (Sekretariat) --</option>
                    @foreach($sekretariatList as $sekre)
                    <option value="{{ $sekre->id }}" {{ old('sekretariat_id') == $sekre->id ? 'selected' : '' }}>
                        {{ $sekre->name }} ({{ $sekre->email }})
                    </option>
                    @endforeach
                </select>
                @error('sekretariat_id')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Keterangan / Deskripsi -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Keterangan Audit Fisik <span class="text-red-500">*</span>
                </label>
                <textarea name="keterangan" rows="4"
                    class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 text-xs text-slate-700 transition outline-none resize-none"
                    placeholder="Tuliskan keterangan detail temuan pemeriksaan fisik..." required>{{ old('keterangan') }}</textarea>
                @error('keterangan')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Foto Fisik -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Foto Bukti Fisik <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-blue-300 transition cursor-pointer bg-slate-50/50"
                     onclick="document.getElementById('foto').click()">
                    <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-xs text-slate-500 font-medium">Klik untuk memilih foto fisik</p>
                    <p class="text-[10px] text-slate-400 mt-1">PNG, JPG, JPEG — maks 5MB</p>
                    <input type="file" id="foto" name="foto" accept="image/*" class="hidden" required
                           onchange="showPreview(this)">
                </div>
                <div id="preview-wrapper" class="hidden mt-3 p-2 border border-slate-100 rounded-xl bg-slate-50">
                    <img id="foto-preview" src="" alt="Preview" class="rounded-lg max-h-48 object-cover mx-auto">
                    <p id="preview-name" class="text-[10px] text-slate-400 text-center mt-1"></p>
                </div>
                @error('foto')
                <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-3 pt-3 border-t border-slate-100">
                <a href="{{ route('auditor.audit-fisik') }}"
                   class="flex-1 py-2.5 rounded-xl border border-slate-250 text-slate-600 text-xs font-semibold text-center hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="flex-1 py-2.5 rounded-xl text-white text-xs font-semibold transition bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-md">
                    Tugaskan Audit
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
