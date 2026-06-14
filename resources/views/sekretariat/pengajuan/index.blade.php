@extends('layouts.app')

@section('title', 'Pengajuan')
@section('header', 'Daftar Pengajuan')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Daftar Dokumen yang Diajukan</h2>
        <p class="text-gray-600 mt-1">Dokumen yang sudah diajukan ke auditor</p>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No. Rekaman</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Rekaman</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Lokasi Gedung</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Petugas</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">File Pengajuan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Keterangan</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dokumen as $doc)
                @php $pengajuan = $doc->pengajuan->first(); @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-sm">{{ $doc->no_rekaman }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ $doc->nama_rekaman }}</td>
                    <td class="px-4 py-3 text-sm">{{ $doc->lokasi_gedung }}</td>
                    <td class="px-4 py-3 text-sm">{{ $doc->petugas->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                            {{ ucfirst($doc->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($pengajuan && $pengajuan->file_pengajuan)
                        <a href="{{ Storage::url($pengajuan->file_pengajuan) }}" target="_blank"
                            class="text-blue-600 hover:text-blue-800 text-sm">
                            Lihat PDF
                        </a>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($pengajuan && $pengajuan->keterangan)
                        {{ substr($pengajuan->keterangan, 0, 50) }}{{ strlen($pengajuan->keterangan) > 50 ? '...' : '' }}
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex gap-1 justify-center">
                            <a href="{{ route('sekretariat.pengajuan.show', $doc->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs transition">
                                Detail
                            </a>
                            <a href="{{ route('sekretariat.pengajuan.edit', $doc->id) }}"
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs transition">
                                Upload File
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Belum ada data pengajuan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection