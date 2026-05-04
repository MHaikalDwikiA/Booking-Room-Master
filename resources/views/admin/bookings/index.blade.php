@extends('layout.mainlayout')

@section('title', 'Persetujuan Booking')

@section('content')
<div class="max-w-7xl mx-auto w-full">

    {{-- ===== Page Header ===== --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="font-h1 text-h1 text-on-surface mb-2">Menunggu Persetujuan</h2>
            <p class="font-body-base text-body-base text-on-surface-variant">
                Kelola permintaan peminjaman ruangan yang memerlukan konfirmasi Anda.
            </p>
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 bg-surface-container flex items-center gap-2 text-on-surface border border-outline-variant rounded-DEFAULT hover:bg-surface-variant transition-colors font-label-md text-label-md font-medium shadow-sm">
                <span class="material-symbols-outlined text-[18px]">filter_list</span>
                Filter
            </button>
        </div>
    </div>

    {{-- ===== Summary Cards ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-surface border border-surface-variant rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-label-md text-label-md text-on-surface-variant font-medium">Total Pending</h3>
                <span class="material-symbols-outlined text-tertiary">pending_actions</span>
            </div>
            <p class="font-h1 text-h1 text-on-surface">{{ $pendingCount ?? 0 }}</p>
        </div>
        <div class="bg-surface border border-surface-variant rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-label-md text-label-md text-on-surface-variant font-medium">Booking Hari Ini</h3>
                <span class="material-symbols-outlined text-primary">today</span>
            </div>
            <p class="font-h1 text-h1 text-on-surface">{{ $todayCount ?? 0 }}</p>
        </div>
        <div class="bg-surface border border-surface-variant rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-label-md text-label-md text-on-surface-variant font-medium">Ruangan Terfavorit</h3>
                <span class="material-symbols-outlined text-secondary">star</span>
            </div>
            <p class="font-h3 text-h3 text-on-surface">{{ $favoriteRoom ?? '-' }}</p>
        </div>
    </div>

    {{-- ===== Data Table ===== --}}
    <div class="bg-surface border border-surface-variant rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-surface-variant">
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider font-semibold">User</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider font-semibold">Ruangan</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider font-semibold">Tanggal &amp; Waktu</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider font-semibold">Keperluan</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-surface-container-low transition-colors group">
                            {{-- User Column --}}
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-primary-container text-primary flex items-center justify-center font-label-md font-bold shrink-0">
                                        {{ strtoupper(substr($booking->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md text-on-surface font-semibold">{{ $booking->user->name }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $booking->user->department ?? $booking->user->username }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Room Column --}}
                            <td class="py-4 px-6">
                                <p class="font-label-md text-label-md text-on-surface font-medium">{{ $booking->room->name }}</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Kapasitas {{ $booking->room->capacity }} org</p>
                            </td>

                            {{-- Date & Time Column --}}
                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2 text-on-surface font-label-md text-label-md">
                                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant">calendar_today</span>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                                        {{ $booking->start_time }} - {{ $booking->end_time }}
                                    </div>
                                </div>
                            </td>

                            {{-- Purpose Column --}}
                            <td class="py-4 px-6 max-w-xs">
                                <p class="font-body-sm text-body-sm text-on-surface truncate" title="{{ $booking->purpose }}">
                                    {{ $booking->purpose }}
                                </p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-[#fff3cd] text-[#856404] mt-1">
                                    Pending
                                </span>
                            </td>

                            {{-- Action Column --}}
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Tolak --}}
                                    <button class="px-3 py-1.5 bg-error text-on-error rounded font-label-md text-label-md font-medium hover:bg-error/90 transition-colors shadow-sm"
                                            onclick="openRejectModal({{ $booking->id }})">
                                        Tolak
                                    </button>
                                    {{-- Setujui --}}
                                    <form method="POST" action="{{ route('admin.bookings.approve', $booking->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-primary text-on-primary rounded font-label-md text-label-md font-medium hover:bg-primary/90 transition-colors shadow-sm">
                                            Setujui
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <span class="material-symbols-outlined text-[48px] block mb-3 text-outline-variant">event_available</span>
                                <p class="font-body-base text-body-base text-on-surface-variant">Tidak ada booking yang menunggu persetujuan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if(isset($bookings) && method_exists($bookings, 'hasPages') && $bookings->hasPages())
            <div class="bg-surface px-6 py-4 border-t border-surface-variant flex items-center justify-between">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan {{ $bookings->firstItem() }} hingga {{ $bookings->lastItem() }} dari {{ $bookings->total() }} data
                </p>
                <div class="flex gap-1">
                    @if($bookings->onFirstPage())
                        <button class="p-1 rounded text-on-surface-variant hover:bg-surface-variant disabled:opacity-50" disabled>
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                    @else
                        <a href="{{ $bookings->previousPageUrl() }}" class="p-1 rounded text-on-surface-variant hover:bg-surface-variant">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </a>
                    @endif

                    @foreach($bookings->getUrlRange(1, $bookings->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="w-8 h-8 rounded font-label-md text-label-md flex items-center justify-center transition-colors
                                  {{ $page == $bookings->currentPage() ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface-variant' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if($bookings->hasMorePages())
                        <a href="{{ $bookings->nextPageUrl() }}" class="p-1 rounded text-on-surface-variant hover:bg-surface-variant">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </a>
                    @else
                        <button class="p-1 rounded text-on-surface-variant opacity-50 cursor-not-allowed" disabled>
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

</div>

{{-- ===== Reject Modal ===== --}}
<div class="fixed inset-0 z-50 hidden" id="reject-modal">
    <div class="absolute inset-0 bg-inverse-surface/40 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-surface rounded-lg shadow-xl max-w-lg w-full overflow-hidden transform transition-all">
            <div class="px-6 py-4 border-b border-surface-variant flex justify-between items-center">
                <h3 class="font-h3 text-h3 text-on-surface font-semibold">Tolak Persetujuan Booking</h3>
                <button class="text-on-surface-variant hover:text-on-surface transition-colors" onclick="closeRejectModal()">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-6">
                <div class="mb-4 bg-error-container/20 p-4 rounded-md flex gap-3">
                    <span class="material-symbols-outlined text-error mt-0.5">warning</span>
                    <div>
                        <p class="font-label-md text-label-md font-semibold text-on-surface mb-1">Anda akan menolak booking ini</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Tindakan ini akan memberitahu pemohon bahwa ruangan tidak dapat digunakan pada waktu yang diminta.
                        </p>
                    </div>
                </div>
                <form id="reject-form" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block font-label-md text-label-md font-medium text-on-surface mb-2" for="reject-reason">
                            Alasan Penolakan <span class="text-error">*</span>
                        </label>
                        <textarea class="w-full border border-outline rounded-md p-3 font-body-base text-body-base text-on-surface focus:ring-2 focus:ring-primary focus:border-primary bg-surface-container-lowest resize-none"
                                  id="reject-reason"
                                  name="rejection_reason"
                                  placeholder="Masukkan alasan penolakan untuk diberikan kepada pemohon..."
                                  rows="4"
                                  required></textarea>
                        <p class="mt-1.5 font-body-sm text-body-sm text-on-surface-variant">Alasan ini akan dikirim via email kepada user.</p>
                    </div>
                </form>
            </div>
            <div class="px-6 py-4 border-t border-surface-variant bg-surface-container-low flex justify-end gap-3">
                <button class="px-4 py-2 bg-surface text-on-surface border border-outline rounded-md font-label-md text-label-md font-medium hover:bg-surface-variant transition-colors"
                        onclick="closeRejectModal()">
                    Batal
                </button>
                <button class="px-4 py-2 bg-error text-on-error rounded-md font-label-md text-label-md font-medium hover:bg-error/90 shadow-sm transition-colors"
                        onclick="document.getElementById('reject-form').submit()">
                    Konfirmasi Penolakan
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openRejectModal(bookingId) {
        const form = document.getElementById('reject-form');
        form.action = `/admin/bookings/${bookingId}/reject`;
        document.getElementById('reject-modal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('reject-modal').classList.add('hidden');
        document.getElementById('reject-reason').value = '';
    }
</script>
@endpush

@endsection
