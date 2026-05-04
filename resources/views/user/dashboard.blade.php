@extends('layout.mainlayout')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- ===== Welcome Banner ===== --}}
    <section class="rounded-xl bg-gradient-to-r from-primary-fixed to-secondary-fixed p-8 mb-8 relative overflow-hidden flex items-center shadow border border-outline-variant/30">
        <div class="relative z-10 w-full md:w-2/3">
            <h1 class="font-h1 text-h1 text-on-primary-fixed mb-3">
                Selamat Datang, {{ auth()->user()->name }}!
            </h1>
            <p class="font-body-base text-body-base text-on-primary-fixed-variant">
                Pantau ketersediaan ruangan dan kelola jadwal booking harian Anda secara real-time melalui dashboard ini.
            </p>
            <a href="{{ route('rooms.index') }}"
               class="mt-6 inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2 rounded-lg font-label-md text-label-md hover:bg-blue-700 transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[18px]">list</span>
                Daftar Ruangan
            </a>
        </div>
        {{-- Decorative background --}}
        <div class="absolute right-0 top-0 bottom-0 w-1/3 opacity-30 pointer-events-none mix-blend-multiply"
             style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAaSj028wW9VNEGwFaZdzKIJKVvGp4LKzru93hEzsi1mH3lfo0OPCom_9SmDuZIoaw6lXE4635JuLznFhO_FeKdgvXTqgbgTCwQbqZK0RIbLDUO_btqvbQcjD5WYJYNPhcfxbagzuv6MGvOzyPPH1e64GvNUE5dHn2loePlwFLhyJQgoNtyz5of-a-TGvoIzijQwkXgs0iZ5-1BcgwftGRr3biBKc6PNYNzZPS8ZrbcOpjwBrZf4lz3e2_IHY9nHfm9gh8ojvcaQQ'); background-size: cover; background-position: right;">
        </div>
    </section>

    {{-- ===== Statistik ===== --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-8">
        {{-- Stat Card: Total Booking --}}
        <div class="bg-surface rounded-xl p-6 shadow border border-surface-variant flex items-center gap-4 hover:shadow-md transition-shadow duration-300">
            <div class="bg-primary-fixed h-12 w-12 rounded-lg text-primary-fixed-variant flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">library_books</span>
            </div>
            <div>
                <p class="font-label-md text-label-md text-on-surface-variant mb-1">Total Booking</p>
                <p class="font-h2 text-h2 text-on-surface">{{ $totalBooking ?? 0 }}</p>
            </div>
        </div>

        {{-- Stat Card: Booking Aktif --}}
        <div class="bg-surface rounded-xl p-6 shadow border border-surface-variant flex items-center gap-4 hover:shadow-md transition-shadow duration-300">
            <div class="bg-tertiary-fixed h-12 w-12 rounded-lg text-tertiary-fixed-variant flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">pending_actions</span>
            </div>
            <div>
                <p class="font-label-md text-label-md text-on-surface-variant mb-1">Booking Aktif</p>
                <p class="font-h2 text-h2 text-on-surface">{{ $activeBooking ?? 0 }}</p>
            </div>
        </div>

        {{-- Stat Card: Ruangan Tersedia --}}
        <div class="bg-surface rounded-xl p-6 shadow border border-surface-variant flex items-center gap-4 hover:shadow-md transition-shadow duration-300">
            <div class="bg-secondary-fixed h-12 w-12 rounded-lg text-secondary-fixed-variant flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;">meeting_room</span>
            </div>
            <div>
                <p class="font-label-md text-label-md text-on-surface-variant mb-1">Ruangan Tersedia</p>
                <p class="font-h2 text-h2 text-on-surface">{{ $availableRooms ?? 0 }}</p>
            </div>
        </div>
    </section>

    {{-- ===== Aktivitas Terbaru ===== --}}
    <section class="bg-surface rounded-xl shadow border border-surface-variant overflow-hidden">
        <div class="p-6 border-b border-surface-variant flex flex-row justify-between items-center bg-surface-container-lowest">
            <div>
                <h2 class="font-h3 text-h3 text-on-surface">Aktivitas Terbaru</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Daftar booking ruangan yang baru saja Anda buat.</p>
            </div>
            <a href="{{ route('bookings.index') }}"
               class="font-label-md text-label-md text-blue-600 hover:text-blue-700 transition-colors py-2 px-4 rounded-lg hover:bg-blue-50">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-surface-variant">
                        <th class="font-label-md text-label-md text-on-surface-variant py-4 px-6 w-1/3">Ruangan</th>
                        <th class="font-label-md text-label-md text-on-surface-variant py-4 px-6 w-1/4">Tanggal &amp; Waktu</th>
                        <th class="font-label-md text-label-md text-on-surface-variant py-4 px-6">Keperluan</th>
                        <th class="font-label-md text-label-md text-on-surface-variant py-4 px-6 w-[120px] text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="font-body-sm text-body-sm text-on-surface">
                    @forelse($recentBookings as $booking)
                        <tr class="border-b border-surface-variant hover:bg-surface-container-lowest transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-medium text-on-surface">{{ $booking->room->name }}</div>
                                <div class="text-on-surface-variant text-xs mt-0.5">Kapasitas: {{ $booking->room->capacity }} Orang</div>
                            </td>
                            <td class="py-4 px-6 text-on-surface-variant">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                    {{ $booking->date->translatedFormat('d M Y') }}
                                </div>
                                <div class="flex items-center gap-1.5 text-xs">
                                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                                    {{ $booking->start_time }} - {{ $booking->end_time }}
                                </div>
                            </td>
                            <td class="py-4 px-6 text-on-surface-variant">{{ $booking->purpose }}</td>
                            <td class="py-4 px-6 text-right">
                                @php $badge = $booking->statusBadge(); @endphp
                                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-full font-label-caps text-label-caps w-full max-w-[90px] {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-on-surface-variant font-body-sm text-body-sm">
                                <span class="material-symbols-outlined text-[48px] block mb-2 text-outline-variant">calendar_month</span>
                                Belum ada booking. <a href="{{ route('bookings.create') }}" class="text-primary underline">Buat booking pertama Anda.</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
