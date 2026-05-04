@php $role = auth()->user()->role ?? 'user'; @endphp

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden md:hidden transition-opacity opacity-0" onclick="toggleSidebar()"></div>

<nav id="sidebar" class="fixed left-0 top-0 h-screen w-64 border-r border-slate-200 bg-white z-50 flex flex-col py-6 transition-transform transform -translate-x-full md:translate-x-0">
    <!-- Brand -->
    <div class="px-6 mb-6 flex items-center gap-3">
        @if($role === 'admin')
            <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">domain</span>
            </div>
            <div class="flex flex-col">
                <span class="text-lg font-black text-blue-600 leading-tight">Resource Manager</span>
                <span class="text-xs text-slate-500 tracking-wide">Admin Portal</span>
            </div>
        @else
            <span class="text-xl font-black tracking-tighter text-blue-600">RoomBook</span>
        @endif
    </div>

    <!-- Quick Action Button -->
    <div class="px-4 mb-6">
        <a href="{{ $role === 'admin' ? route('admin.bookings.index') : route('rooms.index') }}"
           class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white py-2.5 px-4 rounded-lg text-sm font-medium transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">list</span>
            {{ $role === 'admin' ? 'Daftar Pesanan' : 'Daftar Ruangan' }}
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 flex flex-col gap-1 px-2 overflow-y-auto">
        @if($role === 'admin')
            {{-- Admin Navigation --}}
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('admin.dashboard') ? 'text-blue-700 bg-blue-50 border-l-4 border-blue-600 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 border-l-4 border-transparent' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('admin.dashboard')) style="font-variation-settings: 'FILL' 1;" @endif>dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.rooms.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('admin.rooms*') ? 'text-blue-700 bg-blue-50 border-l-4 border-blue-600 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 border-l-4 border-transparent' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('admin.rooms*')) style="font-variation-settings: 'FILL' 1;" @endif>meeting_room</span>
                <span>Kelola Ruangan</span>
            </a>
            <a href="{{ route('admin.bookings.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('admin.bookings*') ? 'text-blue-700 bg-blue-50 border-l-4 border-blue-600 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 border-l-4 border-transparent' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('admin.bookings*')) style="font-variation-settings: 'FILL' 1;" @endif>event_available</span>
                <span>Persetujuan Booking</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-lg transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('admin.users*') ? 'text-blue-700 bg-blue-50 border-l-4 border-blue-600 font-semibold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-50 border-l-4 border-transparent' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('admin.users*')) style="font-variation-settings: 'FILL' 1;" @endif>group</span>
                <span>Kelola User</span>
            </a>
        @else
            {{-- User Navigation --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 border-l-4 transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('dashboard') ? 'text-blue-700 bg-blue-50 border-blue-600 font-semibold' : 'text-slate-600 border-transparent hover:bg-slate-50 hover:text-blue-600' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('dashboard')) style="font-variation-settings: 'FILL' 1;" @endif>dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('rooms.index') }}"
               class="flex items-center gap-3 px-4 py-3 border-l-4 transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('rooms*') ? 'text-blue-700 bg-blue-50 border-blue-600 font-semibold' : 'text-slate-600 border-transparent hover:bg-slate-50 hover:text-blue-600' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('rooms*')) style="font-variation-settings: 'FILL' 1;" @endif>meeting_room</span>
                <span>Daftar Ruangan</span>
            </a>
            <a href="{{ route('bookings.index') }}"
               class="flex items-center gap-3 px-4 py-3 border-l-4 transition-all duration-200 ease-in-out text-sm
                      {{ request()->routeIs('bookings.index') ? 'text-blue-700 bg-blue-50 border-blue-600 font-semibold' : 'text-slate-600 border-transparent hover:bg-slate-50 hover:text-blue-600' }}">
                <span class="material-symbols-outlined" @if(request()->routeIs('bookings.index')) style="font-variation-settings: 'FILL' 1;" @endif>calendar_month</span>
                <span>Booking Saya</span>
            </a>
        @endif
    </div>

    <!-- Bottom: Logout -->
    <div class="px-2 mt-auto border-t border-slate-200 pt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 text-slate-600 border-l-4 border-transparent hover:bg-red-50 hover:text-red-600 transition-all duration-200 ease-in-out text-sm text-left">
                <span class="material-symbols-outlined">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</nav>
