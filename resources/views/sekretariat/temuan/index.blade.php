@extends('layouts.app')

@section('title', 'Temuan')

@section('content')
{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Data Temuan</h2>
        <p class="text-sm text-slate-400 mt-0.5">Daftar dokumen dengan temuan yang perlu diperbaiki</p>
    </div>
    @php
        $totalTemuan = $dokumen->count();
    @endphp
    @if($totalTemuan > 0)
    <span class="flex items-center gap-1.5 px-3 py-2 bg-red-100 text-red-700 rounded-xl text-sm font-semibold">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        {{ $totalTemuan }} Dokumen memiliki temuan
    </span>
    @endif
</div>

@if(session('success'))
<div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    {{ session('success') }}
</div>
@endif

{{-- Dokumen Cards --}}
<div class="space-y-4">
    @forelse($dokumen as $doc)
    @php
        $pengajuan  = $doc->pengajuan->first();
        $tmnList    = $doc->temuan ?? collect();
    @endphp

    <div class="bg-white rounded-2xl shadow-sm border border-red-200 overflow-hidden">
        {{-- Colored top bar --}}
        <div class="h-1 bg-red-400"></div>

        <div class="p-5">
            <div class="flex items-start justify-between gap-4">
                {{-- Left: info --}}
                <div class="flex items-start gap-4 min-w-0">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 bg-red-100">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-semibold text-slate-800 truncate">{{ $doc->nama_rekaman }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-medium">Ada Temuan</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $doc->no_rekaman }} · {{ $doc->lokasi_gedung }}</p>
                        <div class="flex items-center gap-3 mt-1.5 text-xs text-slate-400">
                            <span>Petugas: <strong class="text-slate-600">{{ $doc->petugas->name ?? '-' }}</strong></span>
                            @if($pengajuan && $pengajuan->file_pengajuan)
                            <a href="{{ Storage::url($pengajuan->file_pengajuan) }}" target="_blank"
                               class="text-indigo-500 hover:text-indigo-700 font-medium">
                                📄 File Pengajuan
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right: Action --}}
                <div class="flex-shrink-0">
                    <a href="{{ route('sekretariat.pengajuan.show', $doc->id) }}"
                       class="text-xs px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition font-medium">
                        Detail
                    </a>
                </div>
            </div>

            {{-- Temuan List --}}
            @if($tmnList->count() > 0)
            <div class="mt-4 space-y-3">
                <div class="flex items-center gap-2 mb-2">
                    <div class="h-px flex-1 bg-slate-100"></div>
                    <p class="text-xs font-semibold text-red-500 uppercase tracking-wide">
                        {{ $tmnList->count() }} Temuan dari Auditor
                    </p>
                    <div class="h-px flex-1 bg-slate-100"></div>
                </div>

                @foreach($tmnList as $tmn)
                <div class="bg-red-50 border border-red-100 rounded-xl p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-2">
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                    @if($tmn->status_perbaikan == 'belum') bg-red-100 text-red-700 border border-red-200
                                    @elseif($tmn->status_perbaikan == 'ditolak') bg-red-50 text-red-500 border border-red-200
                                    @else bg-emerald-100 text-emerald-700 border border-emerald-200
                                    @endif">
                                    @if($tmn->status_perbaikan == 'belum') ⚠️ Belum Diperbaiki
                                    @elseif($tmn->status_perbaikan == 'ditolak') ❌ Perbaikan Ditolak (Harap Perbaiki Ulang)
                                    @else ⏳ Menunggu Verifikasi Auditor
                                    @endif
                                </span>
                                <span class="text-xs text-slate-400">
                                    Dicatat: {{ $tmn->created_at->format('d M Y') }}
                                </span>
                            </div>

                            <p class="text-sm text-red-900 font-medium whitespace-pre-line">{{ $tmn->catatan_temuan }}</p>
                            @if($tmn->lokasi_temuan)
                            <p class="text-xs text-red-500 mt-1">📍 {{ $tmn->lokasi_temuan }}</p>
                            @endif

                            {{-- Foto temuan --}}
                            @if($tmn->foto_temuan)
                            <img src="{{ Storage::url($tmn->foto_temuan) }}" alt="Foto Temuan"
                                 class="mt-2 rounded-lg max-h-32 object-cover border border-red-200 cursor-pointer"
                                 onclick="openImage('{{ Storage::url($tmn->foto_temuan) }}')">
                            @endif

                            {{-- Jika sudah diperbaiki atau ditolak, tampilkan info perbaikan --}}
                            @if($tmn->status_perbaikan == 'sudah' || $tmn->status_perbaikan == 'ditolak')
                            <div class="mt-2 bg-emerald-50/55 border border-emerald-100 rounded-lg px-3 py-2">
                                <p class="text-xs text-emerald-600 font-semibold mb-0.5">Keterangan Perbaikan Terakhir:</p>
                                <p class="text-xs text-emerald-800">{{ $tmn->keterangan_perbaikan }}</p>
                            </div>
                            @endif
                        </div>

                        {{-- Tombol Perbaiki (jika belum diperbaiki atau ditolak) --}}
                        @if($tmn->status_perbaikan == 'belum' || $tmn->status_perbaikan == 'ditolak')
                        <a href="{{ route('sekretariat.temuan.perbaiki', $tmn->id) }}"
                           class="flex-shrink-0 text-xs px-3 py-2 rounded-xl text-white font-semibold transition"
                           style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                            Perbaiki
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    @empty
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 py-16 text-center">
        <svg class="w-14 h-14 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="text-slate-400 font-medium">Tidak ada dokumen dengan temuan aktif</p>
        <a href="{{ route('sekretariat.data-internal') }}" class="inline-block mt-3 text-sm font-medium text-indigo-600 hover:underline">
            Kembali ke Data Internal →
        </a>
    </div>
    @endforelse
</div>

{{-- Lightbox --}}
<div id="lightbox" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" onclick="closeLightbox()">
    <img id="lightbox-img" src="" alt="" class="max-w-full max-h-full rounded-xl shadow-2xl">
</div>

@section('scripts')
<script>
function openImage(url) {
    document.getElementById('lightbox-img').src = url;
    document.getElementById('lightbox').classList.remove('hidden');
}
function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
}
</script>
@endsection
@endsection
