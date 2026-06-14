@extends('layouts.app')

@section('title', 'Riwayat Dokumen')
@section('header', 'Riwayat Dokumen')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Riwayat & Status Dokumen</h2>
        <p class="text-xs text-gray-500 mt-1">Daftar seluruh dokumen beserta status pengajuan dan riwayat aktivitasnya</p>
    </div>

    <!-- Filter & Search Bar -->
    <form method="GET" action="{{ route('sekretariat.riwayat') }}" class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100 flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <label class="block text-gray-600 text-[10px] font-semibold uppercase tracking-wider mb-1">Cari Dokumen</label>
            <div class="relative">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari No. Rekaman, Nama Rekaman, atau Lokasi..." 
                    class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="w-full md:w-48">
            <label class="block text-gray-600 text-[10px] font-semibold uppercase tracking-wider mb-1">Status Dokumen</label>
            <select name="status" class="w-full border border-gray-200 rounded-lg px-2 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <option value="">Semua Status</option>
                <option value="proses" {{ ($status ?? '') == 'proses' ? 'selected' : '' }}>Proses (Belum Upload)</option>
                <option value="uploaded" {{ ($status ?? '') == 'uploaded' ? 'selected' : '' }}>Uploaded</option>
                <option value="diajukan" {{ ($status ?? '') == 'diajukan' ? 'selected' : '' }}>Diajukan (Audit)</option>
                <option value="terverifikasi" {{ ($status ?? '') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="temuan" {{ ($status ?? '') == 'temuan' ? 'selected' : '' }}>Ada Temuan</option>
                <option value="closed" {{ ($status ?? '') == 'closed' ? 'selected' : '' }}>Closed (Selesai)</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm h-[34px]">
                Filter
            </button>
            @if($search || $status)
            <a href="{{ route('sekretariat.riwayat') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition h-[34px] flex items-center justify-center">
                Reset
            </a>
            @endif
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-100">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-12">No</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">No. Rekaman</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Nama Rekaman</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-20">File</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-28">Status</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-40">Departemen & PIC</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-24">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dokumen as $index => $doc)
                <tr class="hover:bg-slate-50 transition">
                    <!-- No -->
                    <td class="px-4 py-3.5 text-xs text-center text-gray-500">{{ $index + 1 }}</td>

                    <!-- No. Rekaman -->
                    <td class="px-4 py-3.5 text-xs font-mono text-gray-700">{{ $doc->no_rekaman }}</td>

                    <!-- Nama Rekaman -->
                    <td class="px-4 py-3.5 text-xs font-medium text-gray-800">{{ $doc->nama_rekaman }}</td>

                    <!-- File -->
                    <td class="px-4 py-3.5 text-center">
                        @php
                        $fileTampil = $doc->file_upload_petugas ?? $doc->file_dokumen;
                        @endphp
                        @if($fileTampil)
                        <a href="{{ Storage::url($fileTampil) }}" target="_blank" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full text-[10px] font-medium border border-blue-100 transition">
                            📄 PDF
                        </a>
                        @else
                        <span class="inline-flex items-center gap-1 bg-red-50 text-red-500 px-2.5 py-1 rounded-full text-[10px] font-medium border border-red-100">
                            Kosong
                        </span>
                        @endif
                    </td>

                    <!-- Status -->
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-xs
                        @if($doc->status == 'proses') bg-yellow-100 text-yellow-800
                        @elseif($doc->status == 'uploaded') bg-orange-100 text-orange-800
                        @elseif($doc->status == 'diajukan') bg-blue-100 text-blue-800
                        @elseif($doc->status == 'terverifikasi') bg-green-100 text-green-800
                        @elseif($doc->status == 'temuan') bg-red-100 text-red-800
                        @elseif($doc->status == 'closed') bg-slate-100 text-slate-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                            {{ ucfirst($doc->status) }}
                        </span>
                    </td>

                    <!-- Departemen & PIC -->
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-800 font-semibold">{{ $doc->pic->departemen ?? '-' }}</span>
                            <span class="text-[10px] text-gray-500">PIC: {{ $doc->pic->name ?? '-' }}</span>
                        </div>
                    </td>

                    <!-- Aksi -->
                    <td class="px-4 py-3.5 text-center">
                        <a href="{{ route('sekretariat.data-internal.show', $doc->id) }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold px-3 py-1.5 rounded-md transition shadow-xs">
                            Detail & Log
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-xs">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Tidak ada riwayat dokumen yang ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
