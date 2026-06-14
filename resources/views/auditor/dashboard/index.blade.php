@extends('layouts.app')

@section('title', 'Dashboard Auditor')

@section('content')
{{-- Welcome Banner --}}
<div class="rounded-2xl p-6 mb-6 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #d97706 0%, #dc2626 100%);">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10" style="background: radial-gradient(circle, white, transparent); transform: translate(20%, -30%);"></div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <p class="text-amber-100 text-sm font-medium mb-1">Selamat datang 👋</p>
            <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
            <p class="text-amber-100 text-sm mt-1">{{ Auth::user()->job_title ?? 'Auditor' }} · {{ Auth::user()->departemen ?? '' }}</p>
        </div>
        <div class="hidden md:block">
            <a href="{{ route('auditor.dokumen-audit') }}"
               class="flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2.5 rounded-xl text-white text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                Antrian Audit
            </a>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#fef3c7;">
            <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['siap_audit'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Siap Diaudit</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#fce7f3;">
            <svg class="w-5 h-5" style="color:#db2777;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['sedang_audit'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Sedang Diajukan</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#d1fae5;">
            <svg class="w-5 h-5" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['closed'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Closed / Selesai</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#f1f5f9;">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Total Dokumen</p>
    </div>
</div>

{{-- Antrian Audit + Alert --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Antrian --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="font-semibold text-slate-800">Antrian Audit</h3>
                @if($stats['siap_audit'] > 0)
                <span class="text-xs px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-700">{{ $stats['siap_audit'] }} menunggu</span>
                @endif
            </div>
            <a href="{{ route('auditor.dokumen-audit') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">Lihat Semua →</a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($antrian as $dok)
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-amber-50 transition">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#fef3c7;">
                    <svg class="w-5 h-5" style="color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-700 truncate">{{ $dok->nama_rekaman }}</p>
                    <p class="text-xs text-slate-400 truncate">
                        {{ $dok->no_rekaman }} · PIC: {{ $dok->pic->name ?? '-' }}
                        @if($dok->petugas)· Petugas: {{ $dok->petugas->name }}@endif
                    </p>
                </div>
                <a href="{{ route('auditor.dokumen-audit.show', $dok->id) }}"
                   class="text-xs px-3 py-1.5 rounded-lg bg-amber-500 text-white font-medium hover:bg-amber-600 transition flex-shrink-0">
                    Review
                </a>
            </div>
            @empty
            <div class="px-6 py-10 text-center">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-3" style="background:#f1f5f9;">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <p class="text-slate-400 text-sm font-medium">Tidak ada antrian audit</p>
                <p class="text-slate-300 text-xs mt-1">Semua dokumen sudah ditangani</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Info + Actions --}}
    <div class="space-y-4">
        {{-- Status Info --}}
        @if($stats['siap_audit'] > 0)
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-amber-800">Perlu Perhatian</p>
                    <p class="text-xs text-amber-600 mt-1">Ada <strong>{{ $stats['siap_audit'] }} dokumen</strong> menunggu proses audit Anda.</p>
                    <a href="{{ route('auditor.dokumen-audit') }}" class="inline-block mt-3 text-xs font-medium text-amber-700 bg-amber-100 hover:bg-amber-200 px-3 py-1.5 rounded-lg transition">
                        Proses Sekarang →
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-emerald-800">Semua Beres!</p>
                    <p class="text-xs text-emerald-600 mt-1">Tidak ada dokumen yang menunggu audit saat ini.</p>
                </div>
            </div>
        </div>
        @endif

        {{-- Quick Actions --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h3 class="font-semibold text-slate-800 mb-3">Aksi Cepat</h3>
            <div class="space-y-2">
                <a href="{{ route('auditor.dokumen-audit') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 transition group">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center transition group-hover:bg-amber-200">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700">Dokumen Audit</p>
                        <p class="text-xs text-slate-400">Semua antrian audit</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection