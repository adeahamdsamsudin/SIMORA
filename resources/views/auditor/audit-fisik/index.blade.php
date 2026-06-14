@extends('layouts.app')

@section('title', 'Audit Fisik')
@section('header', 'Audit Fisik')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Audit Fisik</h2>
            <p class="text-xs text-gray-500 mt-1">Daftar pemeriksaan fisik yang Anda catat dan tugaskan ke Sekretariat</p>
        </div>
        <a href="{{ route('auditor.audit-fisik.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition duration-150 flex items-center gap-1.5 shadow-sm w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Catat Audit Fisik Baru
        </a>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2 text-xs">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('auditor.audit-fisik') }}" class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100 flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <label class="block text-gray-600 text-[10px] font-semibold uppercase tracking-wider mb-1">Cari Keterangan</label>
            <div class="relative">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari berdasarkan deskripsi temuan fisik..." 
                    class="w-full border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="w-full md:w-48">
            <label class="block text-gray-600 text-[10px] font-semibold uppercase tracking-wider mb-1">Status</label>
            <select name="status" class="w-full border border-gray-200 rounded-lg px-2 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                <option value="">Semua Status</option>
                <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending (Diproses)</option>
                <option value="done" {{ ($status ?? '') == 'done' ? 'selected' : '' }}>Selesai (Done)</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm h-[34px]">
                Filter
            </button>
            @if($search || $status)
            <a href="{{ route('auditor.audit-fisik') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition h-[34px] flex items-center justify-center">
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
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-40">Foto Fisik</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Keterangan / Temuan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Bukti Perbaikan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-48">Ditugaskan Ke</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-28">Status</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">Aksi</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">Tanggal Catat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($auditFisikList as $index => $item)
                <tr class="hover:bg-slate-50 transition">
                    <!-- No -->
                    <td class="px-4 py-3.5 text-xs text-center text-gray-500">{{ $index + 1 }}</td>

                    <!-- Foto Fisik -->
                    <td class="px-4 py-3.5">
                        @if($item->foto)
                        <img src="{{ Storage::url($item->foto) }}" alt="Foto Fisik" 
                            class="rounded-xl w-24 h-16 object-cover border border-gray-200 cursor-pointer shadow-sm hover:scale-105 transition"
                            onclick="openImage('{{ Storage::url($item->foto) }}')">
                        @else
                        <span class="text-gray-400 text-xs">-</span>
                        @endif
                    </td>

                    <!-- Keterangan -->
                    <td class="px-4 py-3.5 text-xs text-gray-800 break-words font-medium whitespace-pre-line">{{ $item->keterangan }}</td>

                    <!-- Bukti Perbaikan -->
                    <td class="px-4 py-3.5">
                        @if($item->status == 'done' || $item->status == 'disetujui' || $item->status == 'ditolak')
                        <div class="flex flex-col gap-2">
                            @if($item->foto_perbaikan)
                            <img src="{{ Storage::url($item->foto_perbaikan) }}" alt="Foto Perbaikan" 
                                class="rounded-xl w-24 h-16 object-cover border border-gray-200 cursor-pointer shadow-sm hover:scale-105 transition"
                                onclick="openImage('{{ Storage::url($item->foto_perbaikan) }}')">
                            @endif
                            <span class="text-xs text-gray-850 break-words font-medium whitespace-pre-line leading-relaxed">{{ $item->keterangan_perbaikan }}</span>
                            @if($item->catatan_auditor)
                            <div class="mt-1 p-2 bg-slate-50 border border-slate-150 rounded-lg text-[10px] text-slate-600">
                                <span class="font-bold text-slate-700">Catatan Auditor:</span> {{ $item->catatan_auditor }}
                            </div>
                            @endif
                        </div>
                        @else
                        <span class="text-gray-400 text-xs font-medium italic">Belum ada perbaikan</span>
                        @endif
                    </td>

                    <!-- Ditugaskan Ke -->
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-800 font-semibold">{{ $item->sekretariat->name ?? '-' }}</span>
                            <span class="text-[9px] text-gray-500 font-mono">{{ $item->sekretariat->email ?? '-' }}</span>
                        </div>
                    </td>

                    <!-- Status -->
                    <td class="px-4 py-3.5 text-center">
                        @if($item->status == 'pending')
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 shadow-xs">
                            ⏳ Pending
                        </span>
                        @elseif($item->status == 'done')
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 shadow-xs">
                            ⏳ Perlu Verifikasi
                        </span>
                        @elseif($item->status == 'disetujui')
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shadow-xs">
                            ✅ Disetujui
                        </span>
                        @elseif($item->status == 'ditolak')
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-800 shadow-xs">
                            ❌ Ditolak
                        </span>
                        @else
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-800 shadow-xs">
                            {{ ucfirst($item->status) }}
                        </span>
                        @endif
                    </td>

                    <!-- Aksi -->
                    <td class="px-4 py-3.5 text-center">
                        @if($item->status == 'done')
                        <div class="flex flex-col gap-1.5 justify-center items-center">
                            <!-- ACC Form -->
                            <form action="{{ route('auditor.audit-fisik.acc', $item->id) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1.5 rounded-md transition shadow-xs cursor-pointer"
                                    onclick="return confirm('Apakah Anda yakin menyetujui perbaikan fisik ini?')">
                                    ✓ ACC
                                </button>
                            </form>
                            
                            <!-- Tolak Button -->
                            <button type="button" 
                                data-action="{{ route('auditor.audit-fisik.tolak', $item->id) }}"
                                data-keterangan="{{ $item->keterangan }}"
                                class="w-full bg-red-500 hover:bg-red-600 text-white text-[10px] font-bold px-2.5 py-1.5 rounded-md transition shadow-xs cursor-pointer"
                                onclick="openTolakModal(this)">
                                ✗ Tolak
                            </button>
                        </div>
                        @elseif($item->status == 'pending')
                        <span class="text-gray-400 text-xs italic font-medium">Menunggu perbaikan</span>
                        @elseif($item->status == 'disetujui')
                        <span class="text-emerald-600 text-xs font-bold">✓ Selesai (ACC)</span>
                        @elseif($item->status == 'ditolak')
                        <span class="text-red-600 text-xs font-bold">✗ Ditolak</span>
                        @endif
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Tidak ada riwayat audit fisik yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tolak --}}
<div id="tolak-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl transform transition-all border border-slate-100 flex flex-col gap-4 animate-fade-in">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Tolak Perbaikan Audit Fisik</h3>
            <button onclick="closeTolakModal()" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form id="tolak-form" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-slate-700 text-xs font-semibold mb-1.5">Deskripsi Temuan</label>
                <div id="modal-keterangan-temuan" class="p-3 bg-slate-50 border border-slate-150 rounded-xl text-xs text-slate-600 font-medium whitespace-pre-line leading-relaxed">
                </div>
            </div>

            <div>
                <label for="catatan_auditor" class="block text-slate-700 text-xs font-semibold mb-1.5">Alasan Penolakan <span class="text-red-500">*</span></label>
                <textarea name="catatan_auditor" id="catatan_auditor" rows="3" required
                    class="w-full border border-slate-200 rounded-xl p-3 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition placeholder:text-slate-400"
                    placeholder="Berikan alasan mengapa perbaikan ini ditolak..."></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeTolakModal()"
                    class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl text-xs font-semibold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-semibold transition shadow-sm cursor-pointer">
                    Tolak Perbaikan
                </button>
            </div>
        </form>
    </div>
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
function openTolakModal(button) {
    const actionUrl = button.getAttribute('data-action');
    const keterangan = button.getAttribute('data-keterangan');
    
    document.getElementById('tolak-form').action = actionUrl;
    document.getElementById('modal-keterangan-temuan').innerText = keterangan;
    document.getElementById('catatan_auditor').value = '';
    document.getElementById('tolak-modal').classList.remove('hidden');
}
function closeTolakModal() {
    document.getElementById('tolak-modal').classList.add('hidden');
}

// Close lightbox & modals on Escape key press
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLightbox();
        closeTolakModal();
    }
});
</script>
@endsection
@endsection
