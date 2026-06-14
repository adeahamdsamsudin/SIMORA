@extends('layouts.app')

@section('title', 'Form Pengajuan')
@section('header', 'Form Pengajuan Dokumen')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="mb-6">
        <a href="{{ route('sekretariat.data-internal') }}" class="text-blue-600 hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
        <h3 class="font-semibold text-lg mb-2">Informasi Dokumen</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">No. Rekaman</p>
                <p class="font-medium">{{ $dokumen->no_rekaman }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Nama Rekaman</p>
                <p class="font-medium">{{ $dokumen->nama_rekaman }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Lokasi Gedung</p>
                <p class="font-medium">{{ $dokumen->lokasi_gedung }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Petugas</p>
                <p class="font-medium">{{ $dokumen->petugas->name ?? '-' }}</p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('sekretariat.pengajuan.store', $dokumen->id) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">File Pengajuan <span class="text-red-500">*</span></label>
            <input type="file" name="file_pengajuan" accept=".pdf"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-purple-500" required>
            <p class="text-xs text-gray-500 mt-1">Format: PDF. Max 5MB</p>
            @error('file_pengajuan')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Keterangan</label>
            <textarea name="keterangan" rows="5"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-1 focus:ring-purple-500"
                placeholder="Isi keterangan pengajuan...">{{ old('keterangan') }}</textarea>
            @error('keterangan')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('sekretariat.data-internal') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                Batal
            </a>
            <button type="submit"
                class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>
@endsection