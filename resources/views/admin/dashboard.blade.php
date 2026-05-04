@extends('layout.mainlayout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto w-full">

    {{-- ===== Page Header ===== --}}
    <div class="mb-8">
        <h2 class="font-h1 text-h1 text-slate-900 mb-2">Ikhtisar Hari Ini</h2>
        <p class="font-body-base text-body-base text-slate-500">Pantau aktivitas peminjaman ruangan dan persetujuan yang tertunda.</p>
    </div>

    {{-- ===== Bento Grid Stats ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Stat Card: Total Ruangan --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 flex items-center justify-between relative overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full opacity-50 pointer-events-none"></div>
            <div>
                <p class="font-label-caps text-label-caps text-slate-500 uppercase tracking-wider mb-1">Total Ruangan</p>
                <p class="font-h1 text-h1 text-slate-900">{{ $totalRooms ?? 0 }}</p>
                <p class="text-sm text-green-600 mt-2 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                    {{ $availableRooms ?? 0 }} Tersedia
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center z-10">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">meeting_room</span>
            </div>
        </div>

        {{-- Stat Card: Total Booking --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 flex items-center justify-between relative overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-50 rounded-full opacity-50 pointer-events-none"></div>
            <div>
                <p class="font-label-caps text-label-caps text-slate-500 uppercase tracking-wider mb-1">Total Booking</p>
                <p class="font-h1 text-h1 text-slate-900">{{ $totalBookings ?? 0 }}</p>
                <p class="text-sm text-slate-500 mt-2 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[16px]">trending_up</span>
                    Bulan ini
                </p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center z-10">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">calendar_month</span>
            </div>
        </div>

        {{-- Stat Card: Pending Approval --}}
        <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-xl border border-orange-200 p-6 flex items-center justify-between relative overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
            <div>
                <p class="font-label-caps text-label-caps text-orange-700 uppercase tracking-wider mb-1">Pending Approval</p>
                <p class="font-h1 text-h1 text-orange-900">{{ $pendingBookings ?? 0 }}</p>
                <a class="inline-flex items-center gap-1 text-sm text-orange-600 font-medium mt-2 hover:text-orange-800 transition-colors"
                   href="{{ route('admin.bookings.index') }}">
                    Tinjau Sekarang
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>
            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center z-10 shadow-inner">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">pending_actions</span>
            </div>
        </div>
    </div>

    {{-- ===== Content Grid: Chart & Activity ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Bar Chart Area --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="font-h3 text-h3 text-slate-900">Tren Booking Mingguan</h3>
            </div>
            <div class="p-6 flex-1 flex items-end justify-between gap-2 h-64 mt-4 relative">
                {{-- Y-Axis labels --}}
                <div class="absolute left-6 top-6 bottom-12 flex flex-col justify-between text-xs text-slate-400 font-medium">
                    @php $maxVal = max($weeklyStats ?? [1]); @endphp
                    <span>{{ $maxVal }}</span>
                    <span>{{ round($maxVal * 0.75) }}</span>
                    <span>{{ round($maxVal * 0.5) }}</span>
                    <span>{{ round($maxVal * 0.25) }}</span>
                    <span>0</span>
                </div>
                {{-- Horizontal Grid Lines --}}
                <div class="absolute left-12 right-6 top-6 bottom-12 flex flex-col justify-between pointer-events-none">
                    <div class="w-full border-t border-slate-100 border-dashed h-0"></div>
                    <div class="w-full border-t border-slate-100 border-dashed h-0"></div>
                    <div class="w-full border-t border-slate-100 border-dashed h-0"></div>
                    <div class="w-full border-t border-slate-100 border-dashed h-0"></div>
                    <div class="w-full border-t border-slate-200 h-0"></div>
                </div>
                {{-- Bars --}}
                <div class="w-full flex justify-around items-end h-full pl-8 pb-8 z-10">
                    @php
                        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                        $defaultStats = [0, 0, 0, 0, 0, 0, 0];
                        $stats = $weeklyStats ?? $defaultStats;
                        $maxBooking = max(max($stats), 1);
                    @endphp
                    @foreach($stats as $i => $count)
                        @php $heightPct = round(($count / $maxBooking) * 100); @endphp
                        <div class="w-[10%] bg-blue-{{ $heightPct > 60 ? '600' : ($heightPct > 30 ? '400' : '200') }} hover:bg-blue-{{ $heightPct > 60 ? '700' : ($heightPct > 30 ? '500' : '300') }} rounded-t-sm transition-colors relative group"
                             style="height: {{ max($heightPct, 5) }}%">
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
                                {{ $count }}
                            </span>
                            <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-slate-500">{{ $days[$i] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="font-h3 text-h3 text-slate-900">Aktivitas Terkini</h3>
                <a class="text-sm font-medium text-blue-600 hover:text-blue-700"
                   href="{{ route('admin.bookings.index') }}">Lihat Semua</a>
            </div>
            <div class="flex-1 overflow-y-auto">
                <ul class="divide-y divide-slate-100">
                    @forelse($recentActivities ?? [] as $activity)
                        <li class="p-4 hover:bg-slate-50 transition-colors flex items-start gap-4">
                            @php
                                $iconConfig = [
                                    'pending'   => ['bg-yellow-100 text-yellow-600', 'schedule'],
                                    'approved'  => ['bg-green-100 text-green-600', 'check_circle'],
                                    'rejected'  => ['bg-red-100 text-red-600', 'cancel'],
                                    'cancelled' => ['bg-gray-100 text-gray-500', 'cancel'],
                                ];
                                [$iconClass, $iconName] = $iconConfig[$activity->status] ?? ['bg-slate-100 text-slate-500', 'info'];
                                $badgeConfig = [
                                    'pending'   => ['bg-yellow-100 text-yellow-800', 'Pending'],
                                    'approved'  => ['bg-green-100 text-green-800', 'Disetujui'],
                                    'rejected'  => ['bg-red-100 text-red-800', 'Ditolak'],
                                    'cancelled' => ['bg-gray-100 text-gray-600', 'Dibatalkan'],
                                ];
                                [$badgeClass, $badgeLabel] = $badgeConfig[$activity->status] ?? ['bg-gray-100 text-gray-600', ucfirst($activity->status)];
                            @endphp
                            <div class="w-10 h-10 rounded-full {{ $iconClass }} flex-shrink-0 flex items-center justify-center mt-1">
                                <span class="material-symbols-outlined text-[20px]">{{ $iconName }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-label-md text-label-md text-slate-900 truncate">{{ $activity->room->name }}</p>
                                <p class="font-body-sm text-body-sm text-slate-500 truncate">{{ $activity->user->name }}</p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="px-2 py-0.5 rounded-full font-label-caps text-label-caps {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                    <span class="text-xs text-slate-400">{{ $activity->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="p-8 text-center">
                            <span class="material-symbols-outlined text-[36px] block mb-2 text-slate-300">inbox</span>
                            <p class="font-body-sm text-body-sm text-slate-400">Belum ada aktivitas.</p>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection
