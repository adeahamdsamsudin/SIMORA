@extends('layouts.app')

@section('title', 'Dokumen Audit')
@section('header', 'Daftar Dokumen Audit')

@section('content')
<div class="bg-white rounded-xl shadow-md p-4">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            DOKUMEN AUDIT
        </h2>
        <p class="text-gray-500 text-xs mt-1">Dokumen yang sudah diverifikasi oleh sekretariat</p>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 px-3 py-2 rounded-lg mb-4 flex items-center gap-2 text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-100">
        <table class="min-w-[1000px] w-full bg-white">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase w-8">No</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase w-42">Lokasi & Perusahaan</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase w-38">No. Rekaman</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase w-56">Nama Rekaman</th>
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase w-20">File</th>
                    <th class="px-2 py-2 text-left text-[10px] font-semibold text-gray-600 uppercase w-40">Sekretariat & Nama Auditor</th>
                    <th class="px-2 py-2 text-center text-[10px] font-semibold text-gray-600 uppercase w-30">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dokumen as $index => $doc)
                <tr class="hover:bg-indigo-50/30 transition">
                    <!-- No -->
                    <td class="px-2 py-2 text-[10px] text-center text-gray-500">{{ $index + 1 }}</td>

                    <!-- Lokasi Gedung & Perusahaan (digabung) -->
                    <td class="px-2 py-2">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[10px] text-gray-700 break-words">
                                <span class="font-semibold">Lokasi:</span> {{ $doc->lokasi_gedung }}
                            </span>
                            <span class="text-[10px] text-gray-700 break-words">
                                <span class="font-semibold">Perusahaan:</span> {{ $doc->pic->departemen ?? '-' }}
                            </span>
                        </div>
                    </td>

                    <!-- No. Rekaman -->
                    <td class="px-2 py-2 text-[10px] font-medium text-gray-700 break-words">{{ $doc->no_rekaman }}</td>

                    <!-- Nama Rekaman -->
                    <td class="px-2 py-2 text-[10px] font-medium text-gray-800 break-words line-clamp-3">{{ $doc->nama_rekaman }}</td>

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

                    <!-- Sekretariat & Nama Auditor (digabung) -->
                    <td class="px-2 py-2">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[10px] text-gray-700 break-words">
                                <span class="font-semibold">Sekretariat:</span> {{ $doc->pic->name ?? '-' }}
                            </span>
                            <span class="text-[10px] text-gray-700 break-words">
                                <span class="font-semibold">Auditor:</span> {{ auth()->user()->name ?? '-' }}
                            </span>
                        </div>
                    </td>

                    <!-- Aksi -->
                    <td class="px-2 py-2 text-center">
                        <div class="flex gap-1 justify-center flex-wrap">
                            <!-- Detail -->
                            <a href="{{ route('auditor.dokumen-audit.show', $doc->id) }}"
                                class="inline-flex items-center justify-center gap-0.5 bg-blue-500 hover:bg-blue-600 text-white w-14 h-7 rounded-md text-[9px] font-medium transition shadow-sm">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Detail
                            </a>

                            {{-- Temuan - ke form.blade.php --}}
                            <a href="{{ route('auditor.temuan.form', $doc->id) }}"
                                class="inline-flex items-center justify-center gap-0.5 bg-yellow-500 hover:bg-yellow-600 text-white w-12 h-6 rounded-md text-[9px] font-medium transition shadow-sm">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                Temuan
                            </a>

                            <!-- Close -->
                            <form action="{{ route('auditor.dokumen-audit.close', $doc->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center gap-0.5 bg-green-500 hover:bg-green-600 text-white w-14 h-7 rounded-md text-[9px] font-medium transition shadow-sm"
                                    onclick="return confirm('Yakin ingin menutup dokumen ini?')">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Close
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-3 py-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-sm font-medium">Belum ada dokumen yang siap diaudit</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection