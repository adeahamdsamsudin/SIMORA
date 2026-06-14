@extends('layouts.app')

@section('title', 'Data Internal')
@section('header', 'Data Internal')

@section('content')
<div class="bg-white rounded-xl shadow-md p-4">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            DATA INTERNAL
        </h2>
        <a href="{{ route('sekretariat.data-internal.create') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-2 py-1.5 rounded-lg transition duration-200 flex items-center gap-1 shadow-sm text-[11px] font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Dokumen Baru
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 px-3 py-2 rounded-lg mb-4 flex items-center gap-2 text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- Tabel dengan Scroll Horizontal -->
    <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-100">
        <table class="min-w-[1000px] w-full bg-white">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-10">No</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-36">Lokasi Gedung</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-40">No. Rekaman & Level</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-56">Nama Rekaman</th>
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-20">File</th>
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-28">Status</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-32">Checklist & Retensi</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-36">PERUSAHAAN & PIC</th>
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase tracking-wider w-40">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dokumen as $index => $doc)
                <tr class="hover:bg-blue-50/30 transition duration-150">
                    <!-- No -->
                    <td class="px-2 py-1.5 text-[10px] text-center text-gray-500">{{ $index + 1 }}</td>

                    <!-- Lokasi Gedung -->
                    <td class="px-2 py-1.5 text-[10px] text-gray-700 break-words">{{ $doc->lokasi_gedung }}</td>

                    <!-- No. Rekaman & Level -->
                    <td class="px-2 py-1.5">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[10px] font-mono text-gray-800 break-words">{{ $doc->no_rekaman }}</span>
                            <span class="text-[9px] text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded-full inline-block w-fit">Level: {{ $doc->level_dokumen ?? '-' }}</span>
                        </div>
                    </td>

                    <!-- Nama Rekaman - bisa 2 baris -->
                    <td class="px-2 py-1.5 text-[10px] font-medium text-gray-800 break-words line-clamp-3">{{ $doc->nama_rekaman }}</td>

                    <!-- File -->
                    <td class="px-1 py-1.5 text-center">
                        @php
                        $fileTampil = $doc->file_upload_petugas ?? $doc->file_dokumen;
                        @endphp
                        @if($fileTampil)
                        <a href="{{ Storage::url($fileTampil) }}" target="_blank" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded-full text-[9px] font-medium border border-blue-200">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            PDF
                        </a>
                        @else
                        <span class="inline-flex items-center gap-1 bg-red-50 text-red-500 px-1.5 py-0.5 rounded-full text-[9px] font-medium border border-red-200">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Kosong
                        </span>
                        @endif
                    </td>

                    <!-- Status -->
                    <td class="px-2 py-1.5 text-center">
                        <div class="flex flex-col items-center gap-0.5">
                            <span class="px-1.5 py-0.5 rounded-full text-[9px] font-semibold shadow-sm whitespace-nowrap
                        @if($doc->status == 'proses') bg-yellow-100 text-yellow-800
                        @elseif($doc->status == 'uploaded') bg-orange-100 text-orange-800
                        @elseif($doc->status == 'diajukan') bg-blue-100 text-blue-800
                        @elseif($doc->status == 'terverifikasi') bg-green-100 text-green-800
                        @elseif($doc->status == 'temuan') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                                {{ ucfirst($doc->status) }}
                            </span>
                            @if($doc->status == 'proses' && !$doc->file_upload_petugas)
                            <span class="text-[8px] text-red-500">Belum Ada Dokumen</span>
                            @endif
                            @if($doc->status == 'uploaded')
                            <span class="text-[8px] text-green-500">Sudah Ada Dokumen</span>
                            @endif
                            @if($doc->status == 'diajukan')
                            <span class="text-[8px] text-blue-500">Dokumen diajukan</span>
                            @endif
                            @if($doc->status == 'terverifikasi')
                            <span class="text-[8px] text-green-500">Dokumen diverifikasi</span>
                            @endif
                        </div>
                    </td>

                    <!-- Checklist & Retensi -->
                    <td class="px-2 py-1.5">
                        <div class="flex flex-col gap-0.5">
                            <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[9px] font-semibold w-fit
                            @if($doc->status_checklist == 'online') bg-emerald-100 text-emerald-800
                            @else bg-gray-100 text-gray-600
                            @endif">
                                @if($doc->status_checklist == 'online')
                                <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                @endif
                                Checklist: {{ ucfirst($doc->status_checklist) }}
                            </span>
                            <span class="text-[9px] text-gray-500">Retensi: {{ $doc->masa_retensi ?? '-' }}</span>
                        </div>
                    </td>

                    <!-- PERUSAHAAN & PIC (departemen) -->
                    <td class="px-2 py-1.5">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[10px] font-semibold text-gray-800 break-words">{{ $doc->pic->departemen ?? '-' }}</span>
                            <span class="text-[9px] text-gray-500">PIC: {{ $doc->pic->name ?? '-' }}</span>
                        </div>
                    </td>

                    <!-- AKSI -->
                    <td class="px-2 py-1.5 text-center">
                        <div class="flex gap-0.5 justify-center flex-wrap">
                            <!-- Lihat -->
                            <a href="{{ route('sekretariat.data-internal.show', $doc->id) }}"
                                class="inline-flex items-center justify-center gap-0.5 bg-blue-500 hover:bg-blue-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Lihat
                            </a>

                            <!-- Edit - Hanya jika status proses -->
                            @if($doc->status == 'proses')
                            <a href="{{ route('sekretariat.data-internal.edit', $doc->id) }}"
                                class="inline-flex items-center justify-center gap-0.5 bg-amber-500 hover:bg-amber-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </a>
                            @endif

                            <!-- AJUKAN - Hanya jika status proses -->
                            @if($doc->status == 'proses')
                            <a href="{{ route('sekretariat.pengajuan.form', $doc->id) }}"
                                class="inline-flex items-center justify-center gap-0.5 bg-purple-500 hover:bg-purple-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Ajukan
                            </a>
                            @endif

                            <!-- VERIFIKASI - Hanya jika status uploaded -->
                            @if($doc->status == 'uploaded')
                            <form action="{{ route('sekretariat.data-internal.verifikasi', $doc->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center gap-0.5 bg-indigo-500 hover:bg-indigo-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm"
                                    onclick="return confirm('Yakin ingin memverifikasi?')">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Verif
                                </button>
                            </form>
                            @endif

                            <!-- UPLOAD FILE - Hanya jika status diajukan -->
                            @if($doc->status == 'diajukan')
                            <a href="{{ route('sekretariat.data-internal.edit', $doc->id) }}"
                                class="inline-flex items-center justify-center gap-0.5 bg-emerald-500 hover:bg-emerald-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                Upload
                            </a>
                            @endif

                            <!-- Hapus - Hanya jika status proses -->
                            @if($doc->status == 'proses')
                            <form action="{{ route('sekretariat.data-internal.destroy', $doc->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center justify-center gap-0.5 bg-red-500 hover:bg-red-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-3 py-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-sm font-medium">Belum ada data</p>
                        <p class="text-xs text-gray-400 mt-0.5">Silakan buat dokumen baru</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection