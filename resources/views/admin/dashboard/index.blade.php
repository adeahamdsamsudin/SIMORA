@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
{{-- Welcome Banner --}}
<div class="rounded-2xl p-6 mb-6 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10" style="background: radial-gradient(circle, white, transparent); transform: translate(20%, -30%);"></div>
    <div class="relative z-10">
        <p class="text-indigo-200 text-sm font-medium mb-1">Selamat datang kembali 👋</p>
        <h2 class="text-2xl font-bold">{{ Auth::user()->name }}</h2>
        <p class="text-indigo-200 text-sm mt-1">System Administrator · {{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
</div>

{{-- Stat Cards Row 1: Users --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Total User --}}
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#ede9fe;">
                <svg class="w-5 h-5" style="color:#7c3aed;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <span class="text-xs font-medium px-2 py-1 rounded-lg" style="background:#f5f3ff; color:#7c3aed;">Total</span>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_user'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Total Pengguna</p>
    </div>

    {{-- Sekretariat --}}
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#dbeafe;">
                <svg class="w-5 h-5" style="color:#1d4ed8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span class="text-xs font-medium px-2 py-1 rounded-lg" style="background:#eff6ff; color:#1d4ed8;">Role</span>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_sekretariat'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Sekretariat</p>
    </div>

    {{-- Petugas --}}
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#d1fae5;">
                <svg class="w-5 h-5" style="color:#065f46;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <span class="text-xs font-medium px-2 py-1 rounded-lg" style="background:#ecfdf5; color:#065f46;">Role</span>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_petugas'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Petugas</p>
    </div>

    {{-- Auditor --}}
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:#fef3c7;">
                <svg class="w-5 h-5" style="color:#92400e;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <span class="text-xs font-medium px-2 py-1 rounded-lg" style="background:#fffbeb; color:#92400e;">Role</span>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_auditor'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Auditor</p>
    </div>
</div>

{{-- Stat Cards Row 2: Dokumen --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#f1f5f9;">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_dokumen'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Total Dokumen</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#fef9c3;">
            <svg class="w-5 h-5" style="color:#ca8a04;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['dokumen_diajukan'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Diajukan</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#dbeafe;">
            <svg class="w-5 h-5" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['dokumen_terverifikasi'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Terverifikasi</p>
    </div>

    <div class="stat-card bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center mb-3" style="background:#d1fae5;">
            <svg class="w-5 h-5" style="color:#059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['dokumen_closed'] }}</p>
        <p class="text-sm text-slate-400 mt-1">Closed</p>
    </div>
</div>

{{-- Bottom: Recent Users + Quick Actions --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Recent Users Table --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Pengguna Terbaru</h3>
            <a href="{{ route('admin.users') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">Lihat Semua →</a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($recentUsers as $user)
            <div class="flex items-center gap-4 px-6 py-3.5 hover:bg-slate-50 transition">
                <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                     style="background: linear-gradient(135deg, #6366f1, #a78bfa);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-700 truncate">{{ $user->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $user->job_title ?? '-' }}</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium flex-shrink-0
                    {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700' :
                      ($user->role == 'sekretaris' ? 'bg-blue-100 text-blue-700' :
                      ($user->role == 'auditor' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')) }}">
                    {{ $user->role === 'user' ? 'Petugas' : ucfirst($user->role) }}
                </span>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada pengguna</div>
            @endforelse
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.users.create') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 hover:border-indigo-200 hover:bg-indigo-50 transition group">
                <div class="w-9 h-9 rounded-lg bg-indigo-100 group-hover:bg-indigo-200 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Tambah User</p>
                    <p class="text-xs text-slate-400">Buat akun pengguna baru</p>
                </div>
            </a>

            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50 transition group">
                <div class="w-9 h-9 rounded-lg bg-blue-100 group-hover:bg-blue-200 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-700">Kelola User</p>
                    <p class="text-xs text-slate-400">Edit, hapus, kelola akun</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection