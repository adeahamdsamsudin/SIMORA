@extends('layouts.app')

@section('title', 'Laporan Hasil Audit')
@section('header', 'Laporan Hasil Audit')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Laporan Hasil Audit</h2>
        <p class="text-xs text-gray-500 mt-1">Daftar laporan resmi dan penilaian dari Auditor untuk berkas pengajuan Anda</p>
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('sekretariat.laporan') }}" class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100 flex flex-col md:flex-row gap-3">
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
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm h-[34px] cursor-pointer">
                Filter
            </button>
            @if($search)
            <a href="{{ route('sekretariat.laporan') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition h-[34px] flex items-center justify-center cursor-pointer">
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
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-48">Auditor Pengirim</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-28">Penilaian</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">File Laporan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Keterangan</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">Aksi</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">Tanggal Diterima</th>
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

                    <!-- Pengirim -->
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-800 font-semibold">{{ $item->auditor->name ?? '-' }}</span>
                            <span class="text-[9px] text-gray-500 font-mono">{{ $item->auditor->email ?? '-' }}</span>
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
                    <td class="px-4 py-3.5 text-xs text-gray-600 break-words font-medium max-w-xs truncate leading-relaxed">{{ $item->keterangan ?? '-' }}</td>

                    <!-- Aksi -->
                    <td class="px-4 py-3.5 text-center">
                        <button type="button" 
                            data-dokumen="{{ $item->dokumen ? ($item->dokumen->no_rekaman . ' - ' . $item->dokumen->nama_rekaman) : 'Laporan Umum' }}"
                            data-auditor="{{ $item->auditor->name ?? '-' }} ({{ $item->auditor->email ?? '-' }})"
                            data-penilaian="{{ $item->penilaian }}"
                            data-file="{{ $item->file_laporan ? Storage::url($item->file_laporan) : '' }}"
                            data-keterangan="{{ $item->keterangan ?? 'Tidak ada keterangan tambahan.' }}"
                            data-tanggal="{{ $item->created_at->format('d M Y H:i') }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white text-[10px] font-bold px-2.5 py-1.5 rounded-md transition shadow-xs cursor-pointer"
                            onclick="openDetailModal(this)">
                            Lihat Detail
                        </button>
                    </td>

                    <!-- Tanggal -->
                    <td class="px-4 py-3.5 text-center text-xs text-gray-500">
                        {{ $item->created_at->format('d M Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500 text-xs">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Belum ada laporan hasil audit yang diterima.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Detail Laporan --}}
<div id="detail-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl transform transition-all border border-slate-100 flex flex-col gap-4 animate-fade-in">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Detail Laporan Hasil Audit</h3>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="space-y-4 text-xs text-slate-700">
            <div class="grid grid-cols-3 gap-2 py-1.5 border-b border-slate-50">
                <span class="font-semibold text-slate-500">Dokumen Terkait</span>
                <span id="detail-dokumen" class="col-span-2 font-medium text-slate-800"></span>
            </div>

            <div class="grid grid-cols-3 gap-2 py-1.5 border-b border-slate-50">
                <span class="font-semibold text-slate-500">Auditor Pengirim</span>
                <span id="detail-auditor" class="col-span-2 font-medium text-slate-800"></span>
            </div>

            <div class="grid grid-cols-3 gap-2 py-1.5 border-b border-slate-50">
                <span class="font-semibold text-slate-500">Penilaian Hasil</span>
                <div class="col-span-2">
                    <span id="detail-penilaian" class="inline-flex px-2.5 py-0.5 rounded-lg text-xs font-extrabold bg-blue-50 text-blue-700 border border-blue-100"></span>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-2 py-1.5 border-b border-slate-50">
                <span class="font-semibold text-slate-500">Tanggal Masuk</span>
                <span id="detail-tanggal" class="col-span-2 font-medium text-slate-800"></span>
            </div>

            <div class="flex flex-col gap-1.5 py-1.5">
                <span class="font-semibold text-slate-500">Catatan Rekomendasi / Keterangan</span>
                <div id="detail-keterangan" class="p-3 bg-slate-50 border border-slate-150 rounded-xl text-xs text-slate-750 font-medium whitespace-pre-line leading-relaxed">
                </div>
            </div>

            <div id="detail-file-container" class="pt-3 border-t border-slate-100 flex justify-between items-center">
                <span class="font-semibold text-slate-500">Berkas Hasil Audit</span>
                <a id="detail-file-link" href="" target="_blank"
                    class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 hover:bg-red-100 hover:text-red-800 text-xs font-bold px-3 py-2 rounded-xl border border-red-100 transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Unduh / Buka PDF
                </a>
            </div>
        </div>

        <div class="flex justify-end pt-3 border-t border-slate-100">
            <button type="button" onclick="closeDetailModal()"
                class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>

@section('scripts')
<script>
function openDetailModal(button) {
    const dokumen = button.getAttribute('data-dokumen');
    const auditor = button.getAttribute('data-auditor');
    const penilaian = button.getAttribute('data-penilaian');
    const fileUrl = button.getAttribute('data-file');
    const keterangan = button.getAttribute('data-keterangan');
    const tanggal = button.getAttribute('data-tanggal');
    
    document.getElementById('detail-dokumen').innerText = dokumen;
    document.getElementById('detail-auditor').innerText = auditor;
    document.getElementById('detail-penilaian').innerText = penilaian;
    document.getElementById('detail-tanggal').innerText = tanggal;
    document.getElementById('detail-keterangan').innerText = keterangan;
    
    const fileContainer = document.getElementById('detail-file-container');
    const fileLink = document.getElementById('detail-file-link');
    if (fileUrl) {
        fileLink.href = fileUrl;
        fileContainer.classList.remove('hidden');
    } else {
        fileContainer.classList.add('hidden');
    }
    
    document.getElementById('detail-modal').classList.remove('hidden');
}
function closeDetailModal() {
    document.getElementById('detail-modal').classList.add('hidden');
}

// Close modal on Escape key press
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDetailModal();
    }
});
</script>
@endsection
@endsection
