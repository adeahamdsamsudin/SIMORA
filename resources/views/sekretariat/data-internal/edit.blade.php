@extends('layouts.app')

@section('title', 'Edit Dokumen')
@section('header', 'Edit Dokumen')

@section('content')
<div class="bg-white rounded-xl shadow-md p-4">
    <form method="POST" action="{{ route('sekretariat.data-internal.update', $dokumen->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <!-- Lokasi Gedung -->
            <div class="mb-2">
                <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                    Lokasi Gedung <span class="text-red-500">*</span>
                </label>
                <input type="text" name="lokasi_gedung" value="{{ old('lokasi_gedung', $dokumen->lokasi_gedung) }}"
                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 transition">
                @error('lokasi_gedung') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
            </div>

            <!-- Nama Rekaman -->
            <div class="mb-2">
                <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                    Nama Rekaman <span class="text-red-500">*</span>
                </label>
                <textarea name="nama_rekaman" rows="2"
                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 transition resize-none">{{ old('nama_rekaman', $dokumen->nama_rekaman) }}</textarea>
                @error('nama_rekaman') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <!-- Level Dokumen -->
            <div class="mb-2">
                <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                    Level Dokumen
                </label>
                <input type="text" name="level_dokumen" value="{{ old('level_dokumen', $dokumen->level_dokumen) }}"
                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 transition">
                @error('level_dokumen') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
            </div>

            <!-- No. Rekaman -->
            <div class="mb-2">
                <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                    No. Rekaman <span class="text-red-500">*</span>
                </label>
                <input type="text" name="no_rekaman" value="{{ old('no_rekaman', $dokumen->no_rekaman) }}"
                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 transition">
                @error('no_rekaman') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <!-- Status Checklist -->
            <div class="mb-2">
                <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                    Status Checklist <span class="text-red-500">*</span>
                </label>
                <select name="status_checklist" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500" required>
                    <option value="manual" {{ old('status_checklist', $dokumen->status_checklist) == 'manual' ? 'selected' : '' }}>Manual</option>
                    <option value="online" {{ old('status_checklist', $dokumen->status_checklist) == 'online' ? 'selected' : '' }}>Online</option>
                </select>
                @error('status_checklist') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
            </div>

            <!-- Masa Retensi -->
            <div class="mb-2">
                <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                    Masa Retensi
                </label>
                <input type="text" name="masa_retensi" value="{{ old('masa_retensi', $dokumen->masa_retensi) }}" placeholder="Contoh: 3 Tahun"
                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 transition">
                @error('masa_retensi') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- File Dokumen -->
        <div class="mb-2">
            <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                File Dokumen (PDF)
            </label>
            @if($dokumen->file_dokumen)
            <div class="mb-2">
                <a href="{{ Storage::url($dokumen->file_dokumen) }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-[10px] font-medium">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Lihat PDF saat ini
                </a>
            </div>
            @endif
            <div class="relative">
                <input type="file" name="file_dokumen" accept=".pdf" id="file_dokumen"
                    class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <p class="text-[9px] text-gray-400 mt-0.5">📄 Format: PDF. Max 5MB. Kosongkan jika tidak ingin mengubah file</p>
            @error('file_dokumen') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
        </div>

        <!-- Keterangan -->
        <div class="mb-2">
            <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                Keterangan
            </label>
            <textarea name="keterangan" rows="2"
                class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500 transition resize-none">{{ old('keterangan', $dokumen->keterangan) }}</textarea>
            @error('keterangan') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
        </div>

        <!-- Pilih Petugas -->
        <div class="mb-3">
            <label class="block text-gray-700 text-[11px] font-semibold mb-1">
                Pilih Petugas <span class="text-red-500">*</span>
            </label>
            <select name="petugas_id" class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-green-500" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach($petugasList as $petugas)
                <option value="{{ $petugas->id }}" {{ old('petugas_id', $dokumen->petugas_id) == $petugas->id ? 'selected' : '' }}>
                    {{ $petugas->name }} ({{ $petugas->username }})
                </option>
                @endforeach
            </select>
            @error('petugas_id') <p class="text-red-500 text-[10px] mt-0.5">{{ $message }}</p> @enderror
        </div>

        <!-- Tombol -->
        <div class="flex justify-end gap-2 mt-4 pt-2 border-t border-gray-100">
            <a href="{{ route('sekretariat.data-internal') }}"
                class="inline-flex items-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-[11px] font-medium transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center gap-1 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white px-3 py-1.5 rounded-lg text-[11px] font-medium transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"></path>
                </svg>
                Update
            </button>
        </div>
    </form>
</div>
@endsection