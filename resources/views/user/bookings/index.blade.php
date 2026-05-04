@extends('layout.mainlayout')

@section('title', 'Booking Saya')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- ===== Page Header ===== --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="font-h2 text-h2 text-on-surface">Daftar Booking Saya</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola dan pantau status peminjaman ruangan Anda.</p>
        </div>
    </div>

    {{-- Filter Status --}}
    <div class="flex gap-2 mb-6">
        @foreach([''=>'Semua', 'pending'=>'Pending', 'approved'=>'Disetujui', 'rejected'=>'Ditolak', 'cancelled'=>'Dibatalkan'] as $val => $label)
            <a href="{{ route('bookings.index', array_filter(['status' => $val])) }}"
               class="px-4 py-1.5 rounded-full font-label-md text-label-md text-sm transition-colors
                      {{ request('status') == $val ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant hover:bg-surface-variant' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- ===== Table ===== --}}
    <div class="bg-surface-container-lowest rounded-xl border border-surface-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-surface-variant">
                        <th class="font-label-caps text-label-caps text-on-surface-variant py-4 px-6 uppercase tracking-wider w-16">No</th>
                        <th class="font-label-caps text-label-caps text-on-surface-variant py-4 px-6 uppercase tracking-wider">Ruangan</th>
                        <th class="font-label-caps text-label-caps text-on-surface-variant py-4 px-6 uppercase tracking-wider">Tanggal</th>
                        <th class="font-label-caps text-label-caps text-on-surface-variant py-4 px-6 uppercase tracking-wider">Waktu</th>
                        <th class="font-label-caps text-label-caps text-on-surface-variant py-4 px-6 uppercase tracking-wider">Status</th>
                        <th class="font-label-caps text-label-caps text-on-surface-variant py-4 px-6 uppercase tracking-wider text-right w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant bg-surface-container-lowest">
                    @forelse($bookings as $index => $booking)
                        <tr class="hover:bg-surface-container transition-colors group">
                            <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ $bookings->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-label-md text-label-md text-on-surface">{{ $booking->room->name }}</div>
                                <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $booking->room->floor ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">
                                {{ $booking->date->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">
                                {{ $booking->start_time }} - {{ $booking->end_time }}
                            </td>
                            <td class="py-4 px-6">
                                @php $badge = $booking->statusBadge(); @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-caps text-label-caps {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Detail --}}
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="p-2 rounded-lg text-blue-600 border border-blue-600 hover:bg-blue-50 transition-colors"
                                       title="Lihat Detail">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>

                                    {{-- Edit (pending only) --}}
                                    @if($booking->canEdit())
                                        <a href="{{ route('bookings.edit', $booking) }}"
                                           class="p-2 rounded-lg text-blue-600 border border-blue-600 hover:bg-blue-50 transition-colors"
                                           title="Edit">
                                            <span class="material-symbols-outlined text-[20px]">edit</span>
                                        </a>
                                    @endif

                                    {{-- Cancel (pending/approved) --}}
                                    @if($booking->canCancel())
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                              data-confirm="Apakah Anda yakin ingin membatalkan booking ini? Tindakan ini tidak dapat dibatalkan dan ruangan akan segera tersedia untuk pengguna lain."
                                              data-confirm-title="Batalkan Pemesanan?"
                                              data-confirm-text="Ya, Batalkan"
                                              data-context-1="{{ $booking->room->name }}"
                                              data-context-2="{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d F Y') }} ({{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} WIB)">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="p-2 rounded-lg text-red-600 border border-red-600 hover:bg-red-50 transition-colors"
                                                    title="Batalkan">
                                                <span class="material-symbols-outlined text-[20px]">cancel</span>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Delete (rejected/cancelled) --}}
                                    @if($booking->canDelete())
                                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}"
                                              data-confirm="Apakah Anda yakin ingin menghapus riwayat booking ini?"
                                              data-confirm-title="Hapus Riwayat?"
                                              data-confirm-text="Ya, Hapus"
                                              data-context-1="{{ $booking->room->name }}"
                                              data-context-2="{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d F Y') }} ({{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} WIB)">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-lg text-red-600 border border-red-600 hover:bg-red-50 transition-colors"
                                                    title="Hapus">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <span class="material-symbols-outlined text-[48px] block mb-3 text-outline-variant">calendar_month</span>
                                <p class="font-body-base text-body-base text-on-surface-variant mb-4">Belum ada booking.</p>
                                <a href="{{ route('rooms.index') }}"
                                   class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2 rounded-lg font-label-md text-label-md hover:bg-on-primary-fixed-variant transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                    Buat Booking Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($bookings->hasPages())
            <div class="bg-surface-container-lowest border-t border-surface-variant px-6 py-4 flex items-center justify-between">
                <span class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan {{ $bookings->firstItem() }}–{{ $bookings->lastItem() }} dari {{ $bookings->total() }} data
                </span>
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
