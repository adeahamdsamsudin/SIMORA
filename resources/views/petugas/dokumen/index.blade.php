@extends('layouts.app')

@section('title', 'Dokumen')
@section('header', 'Daftar Dokumen')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Dokumen yang Ditugaskan</h2>
        <p class="text-gray-600 mt-1">Berikut adalah dokumen yang perlu Anda upload</p>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">No. Rekaman</th>
                    <th class="border p-2 text-left">Nama Rekaman</th>
                    <th class="border p-2 text-left">Lokasi Gedung</th>
                    <th class="border p-2 text-left">Level Dokumen</th>
                    <th class="border p-2 text-center">Status</th>
                    <th class="border p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumen as $doc)
                <tr>
                    <td class="border p-2">{{ $doc->no_rekaman }}</td>
                    <td class="border p-2">{{ $doc->nama_rekaman }}</td>
                    <td class="border p-2">{{ $doc->lokasi_gedung }}</td>
                    <td class="border p-2">{{ $doc->level_dokumen ?? '-' }}</td>
                    <td class="border p-2 text-center">
                        <span class="px-2 py-1 rounded text-xs 
                            @if($doc->status == 'proses') bg-yellow-100 text-yellow-800
                            @elseif($doc->status == 'uploaded') bg-green-100 text-green-800
                            @elseif($doc->status == 'diajukan') bg-blue-100 text-blue-800
                            @elseif($doc->status == 'terverifikasi') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($doc->status) }}
                        </span>
                    </td>
                    @if($doc->file_upload_petugas)
                    <a href="{{ route('petugas.dokumen.show', $doc->id) }}" class="text-blue-600 hover:underline text-sm">
                        Lihat PDF
                    </a>
                    @else
                    <span class="text-red-500 text-sm">Belum upload</span>
                    @endif
                    <td class="border p-2 text-center">
                        <div class="flex gap-1 justify-center">
                            <a href="{{ route('petugas.dokumen.show', $doc->id) }}" class="bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600">
                                Lihat
                            </a>
                            @if(!$doc->file_upload_petugas && $doc->status == 'proses')
                            <a href="{{ route('petugas.dokumen.upload', $doc->id) }}" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600">
                                Upload
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border p-2 text-center">Tidak ada dokumen yang ditugaskan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection