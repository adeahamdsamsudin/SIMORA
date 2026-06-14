@extends('layouts.app')

@section('title', 'Detail Dokumen')
@section('header', 'Detail Dokumen')

@section('content')
<div class="bg-white rounded-xl shadow-md p-4 mb-6">
    <!-- Tombol Kembali -->
    <div class="flex justify-between items-center mb-4">
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-[11px] font-medium transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>

        <!-- Tombol Temuan di kanan -->
        <a href="{{ route('auditor.temuan.form', $dokumen->id) }}"
            class="inline-flex items-center gap-0.5 bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded-md text-[9px] font-medium transition shadow-sm">
            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            Buat Temuan
        </a>
    </div>

    <!-- Informasi Dokumen -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <!-- No. Rekaman -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">No. Rekaman</label>
            <p class="text-sm font-mono text-gray-800 bg-gray-50 px-2 py-1 rounded-md">{{ $dokumen->no_rekaman }}</p>
        </div>

        <!-- Nama Rekaman -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">Nama Rekaman</label>
            <p class="text-sm font-medium text-gray-800 bg-gray-50 px-2 py-1 rounded-md">{{ $dokumen->nama_rekaman }}</p>
        </div>

        <!-- Lokasi Gedung -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">Lokasi Gedung</label>
            <p class="text-sm text-gray-700 bg-gray-50 px-2 py-1 rounded-md">{{ $dokumen->lokasi_gedung }}</p>
        </div>

        <!-- Level Dokumen -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">Level Dokumen</label>
            <p class="text-sm text-gray-700 bg-gray-50 px-2 py-1 rounded-md">{{ $dokumen->level_dokumen ?? '-' }}</p>
        </div>

        <!-- Status Checklist -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">Status Checklist</label>
            <p class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold
            @if($dokumen->status_checklist == 'online') bg-emerald-100 text-emerald-800
            @else bg-gray-100 text-gray-600
            @endif">
                @if($dokumen->status_checklist == 'online')
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                @endif
                {{ ucfirst($dokumen->status_checklist) }}
            </p>
        </div>

        <!-- Masa Retensi -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">Masa Retensi</label>
            <p class="text-sm text-gray-700 bg-gray-50 px-2 py-1 rounded-md">{{ $dokumen->masa_retensi ?? '-' }}</p>
        </div>

        <!-- PIC (Pembuat) -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">PIC (Pembuat)</label>
            <p class="text-sm text-gray-700 bg-gray-50 px-2 py-1 rounded-md">{{ $dokumen->pic->name ?? '-' }}</p>
        </div>

        <!-- Status & Tombol Temuan -->
        <div class="mb-1">
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-0.5">Status</label>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm
                @if($dokumen->status == 'proses') bg-yellow-100 text-yellow-800
                @elseif($dokumen->status == 'uploaded') bg-orange-100 text-orange-800
                @elseif($dokumen->status == 'diajukan') bg-blue-100 text-blue-800
                @elseif($dokumen->status == 'terverifikasi') bg-green-100 text-green-800
                @elseif($dokumen->status == 'temuan') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800
                @endif">
                    {{ ucfirst($dokumen->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- File & Keterangan dalam grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 pt-3 border-t border-gray-100">
        <!-- File Dokumen Sekretariat -->
        @if($dokumen->file_dokumen)
        <div>
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-1">
                <svg class="w-3 h-3 inline mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                File Dokumen (Sekretariat)
            </label>
            <a href="{{ Storage::url($dokumen->file_dokumen) }}" target="_blank" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-[10px] font-medium border border-blue-200 transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Lihat PDF
            </a>
        </div>
        @endif

        <!-- Keterangan Sekretariat -->
        @if($dokumen->keterangan)
        <div>
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-1">Keterangan Sekretariat</label>
            <p class="text-xs text-gray-600 bg-gray-50 p-2 rounded-md">{{ $dokumen->keterangan }}</p>
        </div>
        @endif

        <!-- File Upload Petugas -->
        @if($dokumen->file_upload_petugas)
        <div>
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-1">
                <svg class="w-3 h-3 inline mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                File Upload (Petugas)
            </label>
            <a href="{{ Storage::url($dokumen->file_upload_petugas) }}" target="_blank" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-[10px] font-medium border border-blue-200 transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Lihat PDF
            </a>
        </div>
        @endif

        <!-- Keterangan Petugas -->
        @if($dokumen->keterangan_petugas)
        <div>
            <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-1">Keterangan Petugas</label>
            <p class="text-xs text-gray-600 bg-gray-50 p-2 rounded-md">{{ $dokumen->keterangan_petugas }}</p>
        </div>
        @endif
    </div>

    <!-- Pengajuan Section -->
    @php
    $pengajuan = $dokumen->pengajuan->first();
    @endphp
    @if($pengajuan && ($pengajuan->file_pengajuan || $pengajuan->keterangan))
    <div class="mt-4 pt-3 border-t border-gray-100">
        <h4 class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-2">Data Pengajuan</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @if($pengajuan && $pengajuan->file_pengajuan)
            <div>
                <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-1">File Pengajuan</label>
                <a href="{{ Storage::url($pengajuan->file_pengajuan) }}" target="_blank" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-[10px] font-medium border border-blue-200 transition">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Lihat PDF
                </a>
            </div>
            @endif
            @if($pengajuan && $pengajuan->keterangan)
            <div>
                <label class="block text-gray-500 text-[10px] font-semibold uppercase tracking-wider mb-1">Keterangan Pengajuan</label>
                <p class="text-xs text-gray-600 bg-gray-50 p-2 rounded-md">{{ $pengajuan->keterangan }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- Preview PDF -->
@if($dokumen->file_upload_petugas)
<div class="bg-white rounded-xl shadow-md p-4">
    <h3 class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-3 flex items-center gap-1">
        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Preview Dokumen PDF (Upload Petugas)
    </h3>
    <div class="border rounded-lg p-1 bg-gray-50 flex justify-center">
        <iframe src="{{ Storage::url($dokumen->file_upload_petugas) }}"
            class="border-0 rounded shadow-lg"
            style="width: 210mm; height: 297mm; max-width: 100%;"></iframe>
    </div>
</div>
@elseif($dokumen->file_dokumen)
<div class="bg-white rounded-xl shadow-md p-4">
    <h3 class="text-xs font-semibold text-gray-600 uppercase tracking-wider mb-3 flex items-center gap-1">
        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
        </svg>
        Preview Dokumen PDF (Dari Sekretariat)
    </h3>
    <div class="border rounded-lg p-1 bg-gray-50 flex justify-center">
        <iframe src="{{ Storage::url($dokumen->file_dokumen) }}"
            class="border-0 rounded shadow-lg"
            style="width: 210mm; height: 297mm; max-width: 100%;"></iframe>
    </div>
</div>
@endif

<!-- Timeline Riwayat Aktivitas -->
<div class="bg-white rounded-xl shadow-md p-6 mt-6">
    <h3 class="text-xs font-semibold text-gray-700 uppercase tracking-wider mb-4 flex items-center gap-2">
        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Riwayat Aktivitas & Log Dokumen
    </h3>

    <div class="flow-root">
        <ul role="list" class="-mb-8">
            @forelse($dokumen->riwayat->sortByDesc('created_at') as $index => $riwayat)
            <li>
                <div class="relative pb-8">
                    @if($index < $dokumen->riwayat->count() - 1)
                    <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                    @endif
                    <div class="relative flex space-x-3">
                        <div>
                            <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white
                            @if($riwayat->aksi == 'buat') bg-blue-100 text-blue-600
                            @elseif($riwayat->aksi == 'edit') bg-amber-100 text-amber-600
                            @elseif($riwayat->aksi == 'pengajuan') bg-purple-100 text-purple-600
                            @elseif($riwayat->aksi == 'temuan') bg-red-100 text-red-600
                            @elseif($riwayat->aksi == 'perbaikan_temuan') bg-emerald-100 text-emerald-600
                            @elseif($riwayat->aksi == 'closed') bg-slate-100 text-slate-600
                            @else bg-gray-100 text-gray-600
                            @endif">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="flex-1 min-w-0 pt-1.5 flex justify-between space-x-4">
                            <div>
                                <p class="text-xs text-gray-800 font-medium">{{ $riwayat->keterangan }}</p>
                                <p class="text-[10px] text-gray-400 mt-0.5">Oleh: <span class="font-semibold text-gray-600">{{ $riwayat->user->name ?? 'System' }}</span> ({{ ucfirst($riwayat->user->role ?? '') }})</p>
                            </div>
                            <div class="text-right text-[10px] whitespace-nowrap text-gray-400 pt-0.5">
                                <time datetime="{{ $riwayat->created_at }}">{{ $riwayat->created_at->format('d M Y H:i') }}</time>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
            @empty
            <li class="text-xs text-gray-500 py-2">Belum ada riwayat aktivitas untuk dokumen ini.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection