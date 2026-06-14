@extends('layouts.app')

@section('title', 'Upload Dokumen')
@section('header', 'Upload Dokumen')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Upload Dokumen: {{ $dokumen->nama_rekaman }}</h2>

    <form method="POST" action="{{ route('petugas.dokumen.store-upload', $dokumen->id) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">File Dokumen (PDF) <span class="text-red-500">*</span></label>
            <input type="file" name="file_upload_petugas" accept=".pdf"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-500" required>
            <p class="text-xs text-gray-500 mt-1">Format: PDF. Max 5MB</p>
            @error('file_upload_petugas') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Keterangan</label>
            <textarea name="keterangan_petugas" rows="4"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('keterangan_petugas') }}</textarea>
            @error('keterangan_petugas') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end mt-6">
            <a href="{{ route('petugas.dokumen') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2 hover:bg-gray-600">
                Batal
            </a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Upload
            </button>
        </div>
    </form>
</div>
@endsection