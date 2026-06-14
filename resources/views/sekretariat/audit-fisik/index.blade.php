@extends('layouts.app')

@section('title', 'Tugas Audit Fisik')
@section('header', 'Tugas Audit Fisik')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-800">Penugasan Audit Fisik</h2>
        <p class="text-xs text-gray-500 mt-1">Daftar tugas pemeriksaan fisik dari Auditor yang harus Anda tindak lanjuti</p>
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
    <form method="GET" action="{{ route('sekretariat.audit-fisik') }}" class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-100 flex flex-col md:flex-row gap-3">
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
                <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending (Belum Selesai)</option>
                <option value="done" {{ ($status ?? '') == 'done' ? 'selected' : '' }}>Selesai (Done)</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm h-[34px]">
                Filter
            </button>
            @if($search || $status)
            <a href="{{ route('sekretariat.audit-fisik') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2 rounded-lg transition h-[34px] flex items-center justify-center">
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
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-40">Foto Temuan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Keterangan / Temuan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Bukti Perbaikan</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider w-48">Auditor Penugasan</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-28">Status</th>
                    <th class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-36">Aksi</th>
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
                            <span class="text-xs text-gray-855 break-words font-medium whitespace-pre-line leading-relaxed">{{ $item->keterangan_perbaikan }}</span>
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

                    <!-- Ditugaskan Oleh -->
                    <td class="px-4 py-3.5">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-800 font-semibold">{{ $item->auditor->name ?? '-' }}</span>
                            <span class="text-[9px] text-gray-500 font-mono">{{ $item->auditor->email ?? '-' }}</span>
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
                            ⏳ Menunggu Verifikasi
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
                        @if($item->status == 'pending')
                        <button type="button" 
                            data-action="{{ route('sekretariat.audit-fisik.selesai', $item->id) }}"
                            data-keterangan="{{ $item->keterangan }}"
                            class="bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white text-[10px] font-bold px-3 py-1.5 rounded-md transition shadow-xs cursor-pointer"
                            onclick="openPerbaikanModal(this)">
                            Tandai Selesai
                        </button>
                        @elseif($item->status == 'ditolak')
                        <button type="button" 
                            data-action="{{ route('sekretariat.audit-fisik.selesai', $item->id) }}"
                            data-keterangan="{{ $item->keterangan }}"
                            class="bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-[10px] font-bold px-3 py-1.5 rounded-md transition shadow-xs cursor-pointer"
                            onclick="openPerbaikanModal(this)">
                            Kirim Ulang
                        </button>
                        @elseif($item->status == 'done')
                        <span class="text-blue-600 text-xs font-semibold">Menunggu Verifikasi</span>
                        @elseif($item->status == 'disetujui')
                        <span class="text-emerald-600 text-xs font-semibold">Tugas Selesai (ACC)</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-xs">
                        <svg class="w-12 h-12 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Tidak ada penugasan audit fisik untuk Anda.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Perbaikan --}}
<div id="perbaikan-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl transform transition-all border border-slate-100 flex flex-col gap-4 animate-fade-in">
        <div class="flex justify-between items-center pb-3 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800">Kirim Bukti Perbaikan Audit Fisik</h3>
            <button onclick="closePerbaikanModal()" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form id="perbaikan-form" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-slate-700 text-xs font-semibold mb-1.5">Deskripsi Temuan</label>
                <div id="modal-keterangan-temuan" class="p-3 bg-slate-50 border border-slate-150 rounded-xl text-xs text-slate-600 font-medium whitespace-pre-line leading-relaxed">
                </div>
            </div>

            <div>
                <label for="keterangan_perbaikan" class="block text-slate-700 text-xs font-semibold mb-1.5">Keterangan Perbaikan <span class="text-red-500">*</span></label>
                <textarea name="keterangan_perbaikan" id="keterangan_perbaikan" rows="3" required
                    class="w-full border border-slate-200 rounded-xl p-3 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500 transition placeholder:text-slate-400"
                    placeholder="Jelaskan perbaikan/tindakan yang telah dilakukan untuk menyelesaikan temuan fisik ini..."></textarea>
            </div>

            <div>
                <label for="foto_perbaikan" class="block text-slate-700 text-xs font-semibold mb-1.5">Foto Bukti Perbaikan <span class="text-red-500">*</span></label>
                <div class="flex flex-col gap-2">
                    <input type="file" name="foto_perbaikan" id="foto_perbaikan" accept="image/*" required
                        class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer">
                    <p class="text-[10px] text-slate-400 font-medium">Format: JPG, JPEG, PNG, GIF (Maks. 5MB)</p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closePerbaikanModal()"
                    class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 rounded-xl text-xs font-semibold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-xl text-xs font-semibold transition shadow-sm cursor-pointer">
                    Kirim Perbaikan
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
function openPerbaikanModal(button) {
    const actionUrl = button.getAttribute('data-action');
    const keterangan = button.getAttribute('data-keterangan');
    
    document.getElementById('perbaikan-form').action = actionUrl;
    document.getElementById('modal-keterangan-temuan').innerText = keterangan;
    document.getElementById('perbaikan-modal').classList.remove('hidden');
}
function closePerbaikanModal() {
    document.getElementById('perbaikan-modal').classList.add('hidden');
}

// Close modals on Escape key press
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closePerbaikanModal();
        closeLightbox();
    }
});
</script>
@endsection
@endsection
