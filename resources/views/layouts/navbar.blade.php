<!-- Navbar -->
<nav class="bg-white shadow-sm sticky top-0 z-10">
    <div class="px-6 py-4 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">@yield('header', 'Dashboard')</h2>
        </div>
        <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-600">
                {{ auth()->user()->name }}
                <span class="text-xs text-gray-400">({{ ucfirst(auth()->user()->role) }})</span>
            </span>
        </div>
    </div>
</nav>