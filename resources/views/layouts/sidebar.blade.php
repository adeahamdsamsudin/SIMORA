{{-- Sidebar Premium --}}
<aside class="w-64 flex-shrink-0 flex flex-col overflow-hidden" style="background:#0f172a;">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-5 py-5 border-b" style="border-color:#1e293b;">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #6366f1, #818cf8);">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <div>
            <h1 class="text-white font-bold text-base tracking-wide">SIMORA</h1>
            <p class="text-xs" style="color:#64748b;">Sistem Dok. Audit</p>
        </div>
    </div>

    {{-- User Info --}}
    @auth
    <div class="px-4 py-4 border-b" style="border-color:#1e293b;">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0"
                 style="background: linear-gradient(135deg, #6366f1, #a78bfa);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs capitalize truncate" style="color:#64748b;">
                    @php $role = auth()->user()->role; @endphp
                    {{ $role === 'user' ? 'Petugas' : ucfirst($role) }}
                </p>
            </div>
        </div>
    </div>
    @endauth

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto py-3 px-2">
        @auth
        @php $currentRoute = request()->route()->getName(); @endphp

        @if($role == 'admin')
        <p class="px-3 py-1.5 text-xs font-semibold uppercase tracking-widest mb-1" style="color:#475569;">Menu</p>

        <a href="{{ route('dashboard.admin') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'dashboard.admin') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'dashboard.admin') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'dashboard.admin') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'dashboard.admin') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'dashboard.admin') ? 'text-white' : 'text-slate-400' }}">Dashboard</span>
        </a>

        <a href="{{ route('admin.users') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'admin.users') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'admin.users') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'admin.users') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'admin.users') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'admin.users') ? 'text-white' : 'text-slate-400' }}">Kelola User</span>
        </a>
        @endif

        @if($role == 'sekretaris')
        <p class="px-3 py-1.5 text-xs font-semibold uppercase tracking-widest mb-1" style="color:#475569;">Menu</p>

        <a href="{{ route('dashboard.sekretariat') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ $currentRoute == 'dashboard.sekretariat' ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $currentRoute == 'dashboard.sekretariat' ? 'bg-indigo-600' : '' }}" style="{{ $currentRoute != 'dashboard.sekretariat' ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ $currentRoute == 'dashboard.sekretariat' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ $currentRoute == 'dashboard.sekretariat' ? 'text-white' : 'text-slate-400' }}">Dashboard</span>
        </a>

        <a href="{{ route('sekretariat.data-internal') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'sekretariat.data-internal') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'sekretariat.data-internal') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'sekretariat.data-internal') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'sekretariat.data-internal') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'sekretariat.data-internal') ? 'text-white' : 'text-slate-400' }}">Data Internal</span>
        </a>

        <a href="{{ route('sekretariat.pengajuan') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'sekretariat.pengajuan') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'sekretariat.pengajuan') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'sekretariat.pengajuan') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'sekretariat.pengajuan') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'sekretariat.pengajuan') ? 'text-white' : 'text-slate-400' }}">Pengajuan</span>
        </a>

        <a href="{{ route('sekretariat.temuan') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'sekretariat.temuan') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'sekretariat.temuan') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'sekretariat.temuan') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'sekretariat.temuan') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'sekretariat.temuan') ? 'text-white' : 'text-slate-400' }}">Temuan</span>
        </a>

        <a href="{{ route('sekretariat.riwayat') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'sekretariat.riwayat') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'sekretariat.riwayat') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'sekretariat.riwayat') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'sekretariat.riwayat') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'sekretariat.riwayat') ? 'text-white' : 'text-slate-400' }}">Riwayat</span>
        </a>

        <a href="{{ route('sekretariat.audit-fisik') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'sekretariat.audit-fisik') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'sekretariat.audit-fisik') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'sekretariat.audit-fisik') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'sekretariat.audit-fisik') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 100-4 2 2 0 000 4zM2 17v-.172a2 2 0 01.586-1.414l.828-.828A2 2 0 004 13.344V12a4 4 0 018 0v1.344a2 2 0 00.586 1.414l.828.828A2 2 0 0114 16.828V17a2 2 0 01-2 2H4a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'sekretariat.audit-fisik') ? 'text-white' : 'text-slate-400' }}">Audit Fisik</span>
        </a>

        <a href="{{ route('sekretariat.laporan') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'sekretariat.laporan') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'sekretariat.laporan') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'sekretariat.laporan') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'sekretariat.laporan') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01m-.01 4h.01"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'sekretariat.laporan') ? 'text-white' : 'text-slate-400' }}">Laporan Audit</span>
        </a>
        @endif

        @if($role == 'auditor')
        <p class="px-3 py-1.5 text-xs font-semibold uppercase tracking-widest mb-1" style="color:#475569;">Menu</p>

        <a href="{{ route('dashboard.auditor') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ $currentRoute == 'dashboard.auditor' ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $currentRoute == 'dashboard.auditor' ? 'bg-indigo-600' : '' }}" style="{{ $currentRoute != 'dashboard.auditor' ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ $currentRoute == 'dashboard.auditor' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ $currentRoute == 'dashboard.auditor' ? 'text-white' : 'text-slate-400' }}">Dashboard</span>
        </a>

        <a href="{{ route('auditor.dokumen-audit') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'auditor.dokumen') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'auditor.dokumen') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'auditor.dokumen') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'auditor.dokumen') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'auditor.dokumen') ? 'text-white' : 'text-slate-400' }}">Dokumen Audit</span>
        </a>

        <a href="{{ route('auditor.data-temuan') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ $currentRoute == 'auditor.data-temuan' ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $currentRoute == 'auditor.data-temuan' ? 'bg-indigo-600' : '' }}" style="{{ $currentRoute != 'auditor.data-temuan' ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ $currentRoute == 'auditor.data-temuan' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ $currentRoute == 'auditor.data-temuan' ? 'text-white' : 'text-slate-400' }}">Data Temuan</span>
        </a>

        <a href="{{ route('auditor.riwayat') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'auditor.riwayat') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'auditor.riwayat') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'auditor.riwayat') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'auditor.riwayat') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'auditor.riwayat') ? 'text-white' : 'text-slate-400' }}">Riwayat</span>
        </a>

        <a href="{{ route('auditor.audit-fisik') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'auditor.audit-fisik') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'auditor.audit-fisik') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'auditor.audit-fisik') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'auditor.audit-fisik') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 100-4 2 2 0 000 4zM2 17v-.172a2 2 0 01.586-1.414l.828-.828A2 2 0 004 13.344V12a4 4 0 018 0v1.344a2 2 0 00.586 1.414l.828.828A2 2 0 0114 16.828V17a2 2 0 01-2 2H4a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'auditor.audit-fisik') ? 'text-white' : 'text-slate-400' }}">Audit Fisik</span>
        </a>

        <a href="{{ route('auditor.laporan') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'auditor.laporan') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'auditor.laporan') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'auditor.laporan') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'auditor.laporan') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01m-.01 4h.01"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'auditor.laporan') ? 'text-white' : 'text-slate-400' }}">Laporan Audit</span>
        </a>
        @endif

        @if($role == 'user')
        <p class="px-3 py-1.5 text-xs font-semibold uppercase tracking-widest mb-1" style="color:#475569;">Menu</p>

        <a href="{{ route('dashboard.user') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ $currentRoute == 'dashboard.user' ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $currentRoute == 'dashboard.user' ? 'bg-indigo-600' : '' }}" style="{{ $currentRoute != 'dashboard.user' ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ $currentRoute == 'dashboard.user' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ $currentRoute == 'dashboard.user' ? 'text-white' : 'text-slate-400' }}">Dashboard</span>
        </a>

        <a href="{{ route('petugas.dokumen') }}"
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 {{ str_starts_with($currentRoute ?? '', 'petugas.dokumen') ? 'active' : '' }}">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ str_starts_with($currentRoute ?? '', 'petugas.dokumen') ? 'bg-indigo-600' : '' }}" style="{{ !str_starts_with($currentRoute ?? '', 'petugas.dokumen') ? 'background:#1e293b;' : '' }}">
                <svg class="w-4 h-4 {{ str_starts_with($currentRoute ?? '', 'petugas.dokumen') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
            </div>
            <span class="text-sm font-medium {{ str_starts_with($currentRoute ?? '', 'petugas.dokumen') ? 'text-white' : 'text-slate-400' }}">Dokumen Saya</span>
        </a>
        @endif

        @endauth
    </nav>

    {{-- Logout --}}
    <div class="px-3 py-3 border-t" style="border-color:#1e293b;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-white">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#1e293b;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <span class="text-sm font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>