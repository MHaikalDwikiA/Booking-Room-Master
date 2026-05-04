<header class="sticky top-0 z-30 w-full bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm flex items-center justify-between h-16 px-6 gap-4">
    <div class="flex items-center gap-4">
        <!-- Mobile menu icon -->
        <button onclick="toggleSidebar()" class="material-symbols-outlined cursor-pointer hover:bg-slate-50 p-2 rounded-full transition-colors text-slate-600 md:hidden border-0 bg-transparent">menu</button>
        <span class="text-sm font-bold text-blue-600">Booking System</span>
    </div>
    <div class="flex items-center gap-2">
        <!-- Search bar (optional slot) -->
        @hasSection('topbar-search')
            @yield('topbar-search')
        @endif

        <button class="text-slate-500 hover:bg-slate-50 transition-colors p-2 rounded-full">
            <span class="material-symbols-outlined">notifications</span>
        </button>
        <!-- User Avatar -->
        <div class="ml-2 h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold overflow-hidden cursor-pointer hover:opacity-80 transition-opacity">
            <span class="text-sm font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
        </div>
    </div>
</header>
