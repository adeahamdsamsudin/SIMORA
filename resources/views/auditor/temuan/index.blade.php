@extends('layouts.app')

@section('title', 'Data Temuan')

@section('content')
{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-800">Data Temuan</h2>
        <p class="text-sm text-slate-400 mt-0.5">Semua temuan yang Anda catat beserta status perbaikannya</p>
    </div>
    <div class="flex items-center gap-3">
        @php
            $belumDiperbaiki = $temuan->where('status_perbaikan', 'belum')->count();
            $sudahDiperbaiki = $temuan->where('status_perbaikan', 'sudah')->count();
        @endphp
        <div class="flex gap-2">
            <span class="text-xs px-3 py-1.5 rounded-full font-semibold bg-red-100 text-red-700">
                {{ $belumDiperbaiki }} Belum Diperbaiki
            </span>
            <span class="text-xs px-3 py-1.5 rounded-full font-semibold bg-emerald-100 text-emerald-700">
                {{ $sudahDiperbaiki }} Sudah Diperbaiki
            </span>
        </div>
    </div>
</div>

{{-- Filter Tabs --}}
<div class="flex gap-2 mb-4">
    <button onclick="filterTemuan('all')" id="tab-all"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium transition bg-indigo-600 text-white">
        Semua ({{ $temuan->count() }})
    </button>
    <button onclick="filterTemuan('belum')" id="tab-belum"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium transition bg-white text-slate-600 border border-slate-200 hover:bg-red-50 hover:border-red-200">
        Belum Diperbaiki ({{ $belumDiperbaiki }})
    </button>
    <button onclick="filterTemuan('sudah')" id="tab-sudah"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium transition bg-white text-slate-600 border border-slate-200 hover:bg-emerald-50 hover:border-emerald-200">
        Sudah Diperbaiki ({{ $sudahDiperbaiki }})
    </button>
</div>

{{-- Temuan Cards --}}
<div class="space-y-3" id="temuan-list">
    @forelse($temuan as $item)
    <div class="temuan-card bg-white rounded-2xl shadow-sm border overflow-hidden transition hover:shadow-md
        {{ $item->status_perbaikan == 'belum' ? 'border-red-100' : 'border-emerald-100' }}"
        data-status="{{ $item->status_perbaikan }}">

        {{-- Card Header --}}
        <div class="flex items-start gap-4 p-5">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0
                {{ $item->status_perbaikan == 'belum' ? 'bg-red-100' : 'bg-emerald-100' }}">
                @if($item->status_perbaikan == 'belum')
                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                @else
                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @endif
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="font-semibold text-slate-800 text-sm truncate">
                            {{ $item->dokumen->nama_rekaman ?? 'Dokumen Dihapus' }}
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">
                            {{ $item->dokumen->no_rekaman ?? '-' }}
                            @if($item->dokumen && $item->dokumen->lokasi_gedung)
                                · {{ $item->dokumen->lokasi_gedung }}
                            @endif
                        </p>
                    </div>
                    <span class="flex-shrink-0 text-xs px-2.5 py-1 rounded-full font-semibold
                        @if($item->status_perbaikan == 'belum') bg-red-100 text-red-700
                        @elseif($item->status_perbaikan == 'ditolak') bg-red-50 text-red-600 border border-red-100
                        @else bg-emerald-100 text-emerald-700
                        @endif">
                        @if($item->status_perbaikan == 'belum') Belum Diperbaiki
                        @elseif($item->status_perbaikan == 'ditolak') Perbaikan Ditolak
                        @else Sudah Diperbaiki
                        @endif
                    </span>
                </div>

                <div class="mt-3 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3">
                    <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide mb-1">Catatan Temuan</p>
                    <p class="text-sm text-amber-900">{{ $item->catatan_temuan }}</p>
                </div>

                <div class="flex items-center gap-4 mt-3 text-xs text-slate-400">
                    <span>📍 {{ $item->lokasi_temuan ?? $item->dokumen->lokasi_gedung ?? '-' }}</span>
                    <span>👤 PIC: {{ $item->dokumen->pic->name ?? '-' }}</span>
                    <span>📅 {{ $item->created_at->format('d M Y') }}</span>
                </div>

                @if($item->foto_temuan)
                <div class="mt-3">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Foto Bukti</p>
                    <img src="{{ Storage::url($item->foto_temuan) }}" alt="Foto Temuan"
                         class="rounded-xl max-h-36 object-cover border border-slate-200 cursor-pointer"
                         onclick="openImage('{{ Storage::url($item->foto_temuan) }}')">
                </div>
                @endif

                @if($item->status_perbaikan == 'sudah')
                <div class="mt-3 bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">
                    <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wide mb-1">
                        ✅ Keterangan Perbaikan
                        @if($item->diperbaiki_at)
                            <span class="font-normal text-emerald-500 ml-1">· {{ $item->diperbaiki_at->format('d M Y H:i') }}</span>
                        @endif
                    </p>
                    <p class="text-sm text-emerald-800">{{ $item->keterangan_perbaikan }}</p>
                    
                    @if($item->foto_perbaikan_sekretariat)
                    <div class="mt-2">
                        <p class="text-xs text-emerald-600 font-medium mb-1">Foto Perbaikan:</p>
                        <img src="{{ Storage::url($item->foto_perbaikan_sekretariat) }}" alt="Foto Perbaikan"
                             class="rounded-lg max-h-28 object-cover border border-emerald-200 cursor-pointer"
                             onclick="openImage('{{ Storage::url($item->foto_perbaikan_sekretariat) }}')">
                    </div>
                    @endif

                    @if($item->dokumen && $item->dokumen->file_perbaikan)
                    <div class="mt-2">
                        <p class="text-xs text-emerald-600 font-medium mb-1">Berkas PDF Perbaikan:</p>
                        <a href="{{ Storage::url($item->dokumen->file_perbaikan) }}" target="_blank"
                           class="inline-flex items-center gap-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-full text-[10px] font-semibold border border-indigo-200 transition">
                            📄 Lihat PDF Perbaikan
                        </a>
                    </div>
                    @endif

                    {{-- ACC / Tolak Actions --}}
                    @if($item->status == 'open')
                    <div class="mt-3 pt-3 border-t border-emerald-200/50 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <form action="{{ route('auditor.temuan.acc', $item->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition shadow-sm"
                                onclick="return confirm('Yakin ingin menyetujui perbaikan ini?')">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Setujui (ACC)
                            </button>
                        </form>

                        <form action="{{ route('auditor.temuan.tolak', $item->id) }}" method="POST" class="flex items-center gap-2 w-full md:w-auto">
                            @csrf
                            <input type="text" name="catatan_penolakan" required placeholder="Tulis alasan penolakan..."
                                class="flex-1 min-w-[200px] border border-red-200 rounded-xl px-3 py-1.5 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-100 transition outline-none">
                            <button type="submit" class="inline-flex items-center gap-1 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-xl text-xs font-semibold transition shadow-sm flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Tolak
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="mt-2 text-xs text-emerald-600 font-semibold">
                        ✅ Perbaikan Disetujui (Closed)
                    </div>
                    @endif
                </div>
                @elseif($item->status_perbaikan == 'ditolak')
                <div class="mt-3 bg-red-50 border border-red-100 rounded-xl px-4 py-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-xs text-red-600 font-medium">Perbaikan ditolak. Menunggu perbaikan ulang dari sekretariat...</p>
                </div>
                @else
                <div class="mt-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-2.5 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-xs text-slate-400">Menunggu perbaikan dari sekretariat...</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 py-16 text-center">
        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <p class="text-slate-400 font-medium">Belum ada temuan yang dicatat</p>
        <p class="text-slate-300 text-sm mt-1">Temuan akan muncul setelah Anda melakukan audit</p>
        <a href="{{ route('auditor.dokumen-audit') }}" class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 transition">
            Lihat Antrian Audit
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
function filterTemuan(filter) {
    const cards = document.querySelectorAll('.temuan-card');
    document.querySelectorAll('.tab-btn').forEach(t => {
        t.classList.remove('bg-indigo-600', 'text-white');
        t.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
    });
    document.getElementById('tab-' + filter).classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
    document.getElementById('tab-' + filter).classList.add('bg-indigo-600', 'text-white');
    cards.forEach(card => {
        card.style.display = (filter === 'all' || card.dataset.status === filter) ? '' : 'none';
    });
}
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
