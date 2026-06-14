@extends('layouts.app')

@section('title', 'Laporan Hasil Audit')
@section('header', 'Laporan Hasil Audit')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Laporan Hasil Audit</h2>
            <p class="text-xs text-gray-500 mt-1">Daftar penilaian dan dokumen hasil audit yang telah Anda kirimkan ke Sekretariat</p>
        </div>
        <a href="{{ route('auditor.laporan.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition duration-150 flex items-center gap-1.5 shadow-sm w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Kirim Laporan Baru
        </a>
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('auditor.laporan') }}" class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100 flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <label class="block text-gray-600 text-[10px] font-semibold uppercase tracking-wider mb-1">Cari Laporan</label>
            <div class="relative">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari berdasarkan nomor/nama rekaman, penilaian..." 
                    class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm h-[34px] cursor-pointer">
                Filter
            </button>
            @if($search)
            <a href="{{ route('auditor.laporan') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition h-[34px] flex items-center justify-center cursor-pointer">
                Reset
            </a>
            @endif
        </div>
    </form>

    <!-- Table List -->
    <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-100">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-12">No</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Nomor / Nama Rekaman</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-48">Penerima (Sekretariat)</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-28">Penilaian</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">File Laporan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Keterangan</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">Tanggal Dikirim</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($laporanList as $index => $item)
                <tr class="hover:bg-slate-50 transition">
                    <!-- No -->
                    <td class="px-4 py-3.5 text-xs text-center text-gray-500">{{ $index + 1 }}</td>

                    <!-- Dokumen -->
                    <td class="px-4 py-3.5">
                        @if($item->dokumen)
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-800 font-semibold">{{ $item->dokumen->nama_rekaman ?? '-' }}</span>
                            <span class="text-[9px] text-gray-500 font-mono mt-0.5">{{ $item->dokumen->no_rekaman ?? '-' }}</span>
                        </div>
                        @else
                        <span class="text-gray-400 text-xs italic font-medium">Laporan Umum</span>
                        @endif
                    </td>

                    <!-- Penerima -->
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-800 font-semibold">{{ $item->sekretariat->name ?? '-' }}</span>
                            <span class="text-[9px] text-gray-500 font-mono">{{ $item->sekretariat->email ?? '-' }}</span>
                        </div>
                    </td>

                    <!-- Penilaian -->
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex px-3 py-1 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700 border border-blue-100 shadow-xs">
                            {{ $item->penilaian }}
                        </span>
                    </td>

                    <!-- File Laporan -->
                    <td class="px-4 py-3.5 text-center">
                        @if($item->file_laporan)
                        <a href="{{ Storage::url($item->file_laporan) }}" target="_blank" 
                            class="inline-flex items-center gap-1 bg-red-50 text-red-700 hover:bg-red-100 hover:text-red-800 text-[10px] font-bold px-2.5 py-1.5 rounded-lg border border-red-100 transition shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Buka PDF
                        </a>
                        @else
                        <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>

                    <!-- Keterangan -->
                    <td class="px-4 py-3.5 text-xs text-gray-600 break-words font-medium max-w-xs whitespace-pre-line leading-relaxed">{{ $item->keterangan ?? '-' }}</td>

                    <!-- Tanggal -->
                    <td class="px-4 py-3.5 text-center text-xs text-gray-500">
                        {{ $item->created_at->format('d M Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-xs">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Belum ada laporan audit yang dikirimkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
