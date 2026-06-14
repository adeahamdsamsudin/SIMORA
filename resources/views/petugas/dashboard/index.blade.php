@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
{{-- Welcome Banner --}}
<div class="rounded-2xl p-6 mb-6 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #059669 0%, #0ea5e9 100%);">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10" style="background: radial-gradient(circle, white, transparent); transform: translate(20%, -30%);"></div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <p class="text-emerald-100 text-sm font-medium mb-1">Selamat datang 👋</p>
            <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
            <p class="text-emerald-100 text-sm mt-1">{{ Auth::user()->job_title ?? 'Petugas' }} · {{ Auth::user()->departemen ?? '' }}</p>
        </div>
        <div class="hidden md:block">
            <a href="{{ route('petugas.dokumen') }}"
               class="flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur px-4 py-2.5 rounded-xl text-white text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Dokumen Saya
            </a>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#f1f5f9;">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_dokumen'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Total Ditugaskan</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-red-100 relative overflow-hidden">
        @if($stats['belum_upload'] > 0)
        <div class="absolute top-0 right-0 w-1 h-full bg-red-400"></div>
        @endif
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#fee2e2;">
            <svg class="w-5 h-5" style="color:#dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['belum_upload'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Perlu Upload</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#dbeafe;">
            <svg class="w-5 h-5" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['sudah_upload'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Sudah Upload</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#d1fae5;">
            <svg class="w-5 h-5" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['diajukan'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Selesai / Diajukan</p>
    </div>
</div>

{{-- Progress Bar --}}
@if($stats['total_dokumen'] > 0)
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-6">
    <div class="flex items-center justify-between mb-3">
        <h3 class="font-semibold text-slate-800">Progress Upload Dokumen</h3>
        @php $pct = round((($stats['sudah_upload'] + $stats['diajukan']) / $stats['total_dokumen']) * 100); @endphp
        <span class="text-sm font-bold text-indigo-600">{{ $pct }}%</span>
    </div>
    <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
        <div class="h-full rounded-full transition-all duration-1000"
             style="width: {{ $pct }}%; background: linear-gradient(90deg, #6366f1, #0ea5e9);">
        </div>
    </div>
    <div class="flex items-center gap-4 mt-3 text-xs text-slate-400">
        <span class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span>
            {{ $stats['belum_upload'] }} belum upload
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-blue-400 inline-block"></span>
            {{ $stats['sudah_upload'] }} sudah upload
        </span>
        <span class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
            {{ $stats['diajukan'] }} selesai
        </span>
    </div>
</div>
@endif

{{-- Dokumen Terbaru --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="font-semibold text-slate-800">Dokumen Terbaru</h3>
        <a href="{{ route('petugas.dokumen') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">Lihat Semua →</a>
    </div>
    <div class="divide-y divide-slate-50">
        @forelse($dokumenTerbaru as $dok)
        <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition">
            <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="background: {{ $dok->status == 'proses' ? '#fee2e2' : ($dok->status == 'uploaded' ? '#dbeafe' : '#d1fae5') }};">
                @if($dok->status == 'proses')
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                @elseif($dok->status == 'uploaded')
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                @else
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-700 truncate">{{ $dok->nama_rekaman }}</p>
                <p class="text-xs text-slate-400 truncate">{{ $dok->no_rekaman }} · PIC: {{ $dok->pic->name ?? '-' }}</p>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                @php
                    $sc = match($dok->status) {
                        'proses' => 'bg-red-100 text-red-700',
                        'uploaded' => 'bg-blue-100 text-blue-700',
                        'diajukan' => 'bg-purple-100 text-purple-700',
                        'terverifikasi','closed' => 'bg-emerald-100 text-emerald-700',
                        default => 'bg-slate-100 text-slate-600',
                    };
                @endphp
                <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $sc }}">{{ ucfirst($dok->status) }}</span>
                @if($dok->status == 'proses')
                <a href="{{ route('petugas.dokumen.upload', $dok->id) }}"
                   class="text-xs px-2.5 py-1 rounded-full bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">
                    Upload
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="px-6 py-10 text-center">
            <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            <p class="text-slate-400 text-sm">Belum ada dokumen ditugaskan</p>
        </div>
        @endforelse
    </div>
</div>
@endsection