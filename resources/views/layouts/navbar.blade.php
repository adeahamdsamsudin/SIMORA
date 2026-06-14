{{-- Navbar --}}
<header class="bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between flex-shrink-0">
    <div>
        <h2 class="text-base font-semibold text-slate-800">@yield('title', 'Dashboard')</h2>
        <p class="text-xs text-slate-400 mt-0.5">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>

    <div class="flex items-center gap-4">
        {{-- Greeting --}}
        @auth
        <div class="hidden sm:flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                 style="background: linear-gradient(135deg, #6366f1, #a78bfa);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-700 leading-none">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-400 mt-0.5 capitalize">
                    @php $r = auth()->user()->role; @endphp
                    {{ $r === 'user' ? 'Petugas' : ucfirst($r) }}
                </p>
            </div>
        </div>
        @endauth
    </div>
</header>