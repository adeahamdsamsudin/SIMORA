@extends('layouts.app')

@section('title', 'Detail Pengajuan')
@section('header', 'Detail Pengajuan Dokumen')

@section('content')
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="mb-6">
        <a href="{{ route('sekretariat.pengajuan') }}" class="text-blue-600 hover:underline flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>

    @php
    $pengajuan = $dokumen->pengajuan->first();
    @endphp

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
            <label class="block text-gray-600 text-sm">Petugas</label>
            <p class="font-semibold">{{ $dokumen->petugas->name ?? '-' }}</p>
        </div>
        <div class="mb-4">
            <label class="block text-gray-600 text-sm">Status</label>
            <p class="font-semibold">
                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                    {{ ucfirst($dokumen->status) }}
                </span>
            </p>
        </div>
    </div>

    <!-- File Pengajuan -->
    @if($pengajuan && $pengajuan->file_pengajuan)
    <div class="mb-4">
        <label class="block text-gray-600 text-sm">File Pengajuan</label>
        <a href="{{ Storage::url($pengajuan->file_pengajuan) }}" target="_blank" class="text-blue-600 hover:underline">
            Lihat PDF
        </a>
    </div>
    @endif

    <!-- Keterangan Pengajuan -->
    @if($pengajuan && $pengajuan->keterangan)
    <div class="mb-4">
        <label class="block text-gray-600 text-sm">Keterangan Pengajuan</label>
        <p class="bg-gray-50 p-3 rounded">{{ $pengajuan->keterangan }}</p>
    </div>
    @endif
</div>

<!-- Preview PDF Pengajuan -->
@if($pengajuan && $pengajuan->file_pengajuan)
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="font-semibold text-lg mb-4">Preview Dokumen Pengajuan</h3>
    <div class="border rounded-lg p-2 bg-gray-50">
        <iframe src="{{ Storage::url($pengajuan->file_pengajuan) }}" class="w-full h-screen min-h-[600px] border-0 rounded"></iframe>
    </div>
</div>
@endif
@endsection