@extends('layouts.app')

@section('title', 'Dashboard Sekretariat')

@section('content')
{{-- Welcome Banner --}}
<div class="rounded-2xl p-6 mb-6 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10" style="background: radial-gradient(circle, white, transparent); transform: translate(20%, -30%);"></div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <p class="text-sky-200 text-sm font-medium mb-1">Selamat datang 👋</p>
            <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
            <p class="text-sky-200 text-sm mt-1">{{ Auth::user()->job_title ?? 'Sekretariat' }} · {{ Auth::user()->departemen ?? '' }}</p>
        </div>
        <div class="hidden md:flex gap-3">
            <a href="{{ route('sekretariat.data-internal.create') }}"
               class="flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2.5 rounded-xl text-white text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Dokumen
            </a>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#f1f5f9;">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['total_dokumen'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Total Dokumen</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#fef3c7;">
            <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['dokumen_proses'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Proses</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#dbeafe;">
            <svg class="w-5 h-5" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['dokumen_uploaded'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Uploaded</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#fce7f3;">
            <svg class="w-5 h-5" style="color:#db2777;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['dokumen_diajukan'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Diajukan</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#ede9fe;">
            <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['dokumen_terverifikasi'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Terverifikasi</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#d1fae5;">
            <svg class="w-5 h-5" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['dokumen_closed'] }}</p>
        <p class="text-xs text-slate-400 mt-1">Closed</p>
    </div>
</div>

{{-- Recent Dokumen + Quick Links --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Recent Dokumen --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Dokumen Terbaru</h3>
            <a href="{{ route('sekretariat.data-internal') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">Lihat Semua →</a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($recentDokumen as $dok)
            <div class="flex items-center gap-4 px-6 py-3.5 hover:bg-slate-50 transition">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f1f5f9;">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-700 truncate">{{ $dok->nama_rekaman }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $dok->no_rekaman }} · {{ $dok->petugas->name ?? '-' }}</p>
                </div>
                @php
                    $statusColor = match($dok->status) {
                        'proses' => 'bg-amber-100 text-amber-700',
                        'uploaded' => 'bg-blue-100 text-blue-700',
                        'diajukan' => 'bg-pink-100 text-pink-700',
                        'terverifikasi' => 'bg-purple-100 text-purple-700',
                        'closed' => 'bg-emerald-100 text-emerald-700',
                        default => 'bg-slate-100 text-slate-600',
                    };
                @endphp
                <span class="text-xs px-2.5 py-1 rounded-full font-medium flex-shrink-0 {{ $statusColor }}">
                    {{ ucfirst($dok->status) }}
                </span>
            </div>
            @empty
            <div class="px-6 py-10 text-center">
                <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-slate-400 text-sm">Belum ada dokumen</p>
                <a href="{{ route('sekretariat.data-internal.create') }}" class="text-indigo-600 text-sm font-medium hover:underline mt-1 inline-block">Buat dokumen pertama →</a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('sekretariat.data-internal.create') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 hover:border-indigo-200 hover:bg-indigo-50 transition group">
                <div class="w-9 h-9 rounded-lg bg-indigo-100 group-hover:bg-indigo-200 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Buat Dokumen</p>
                    <p class="text-xs text-slate-400">Input data internal baru</p>
                </div>
            </a>

            <a href="{{ route('sekretariat.data-internal') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 hover:border-sky-200 hover:bg-sky-50 transition group">
                <div class="w-9 h-9 rounded-lg bg-sky-100 group-hover:bg-sky-200 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Data Internal</p>
                    <p class="text-xs text-slate-400">Lihat semua dokumen</p>
                </div>
            </a>

            <a href="{{ route('sekretariat.pengajuan') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 hover:border-pink-200 hover:bg-pink-50 transition group">
                <div class="w-9 h-9 rounded-lg bg-pink-100 group-hover:bg-pink-200 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Pengajuan</p>
                    <p class="text-xs text-slate-400">Dokumen diajukan ke auditor</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection