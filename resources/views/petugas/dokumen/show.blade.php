@extends('layouts.app')

@section('title', 'Detail Dokumen')
@section('header', 'Detail Dokumen')

@section('content')
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="mb-6">
        <a href="{{ route('petugas.dokumen') }}" class="text-blue-600 hover:underline">&larr; Kembali</a>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">No. Rekaman</label>
            <p class="font-semibold">{{ $dokumen->no_rekaman }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Nama Rekaman</label>
            <p class="font-semibold">{{ $dokumen->nama_rekaman }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Lokasi Gedung</label>
            <p class="font-semibold">{{ $dokumen->lokasi_gedung }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Level Dokumen</label>
            <p class="font-semibold">{{ $dokumen->level_dokumen ?? '-' }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Status Checklist</label>
            <p class="font-semibold">{{ ucfirst($dokumen->status_checklist) }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Masa Retensi</label>
            <p class="font-semibold">{{ $dokumen->masa_retensi ?? '-' }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">PIC (Pembuat)</label>
            <p class="font-semibold">{{ $dokumen->pic->name ?? '-' }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Status</label>
            <p class="font-semibold">{{ ucfirst($dokumen->status) }}</p>
        </div>
    </div>

    @if($dokumen->file_dokumen)
    <div class="mb-4">
        <label class="block text-gray-600 text-sm">File Dokumen (dari Sekretariat)</label>
        <a href="{{ Storage::url($dokumen->file_dokumen) }}" target="_blank" class="text-blue-600 hover:underline">
            Lihat PDF
        </a>
    </div>
    @endif

    @if($dokumen->keterangan)
    <div class="mb-4">
        <label class="block text-gray-600 text-sm">Keterangan dari Sekretariat</label>
        <p class="bg-gray-50 p-3 rounded">{{ $dokumen->keterangan ?? '-' }}</p>
    </div>
    @endif

    @if($dokumen->keterangan_petugas)
    <div class="mb-4">
        <label class="block text-gray-600 text-sm">Keterangan Anda</label>
        <p class="bg-gray-50 p-3 rounded">{{ $dokumen->keterangan_petugas }}</p>
    </div>
    @endif
</div>

@if($pdfUrl)
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="font-semibold text-lg mb-4">Preview Dokumen PDF</h3>
    <div class="border rounded-lg p-2 bg-gray-50">
        <iframe src="{{ $pdfUrl }}" class="w-full h-screen min-h-[600px] border-0 rounded"></iframe>
    </div>
</div>
@endif
@endsection