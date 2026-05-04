@extends('layouts.app')

@section('title', 'Semua Riwayat Pemesanan')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="font-h2 text-h2 text-on-surface">Semua Riwayat Pemesanan</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Lihat seluruh riwayat transaksi pemesanan ruangan.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route('admin.bookings.all') }}" class="flex gap-2">
                <select name="status" class="bg-surface-container-highest border border-outline-variant rounded-lg py-2 px-3 text-sm focus:ring-primary focus:border-primary" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pemesan..." class="pl-10 pr-4 py-2 bg-surface-container-highest border border-outline-variant rounded-lg text-sm w-48 focus:ring-primary focus:border-primary" oninput="this.form.submit()">
                </div>
            </form>
        </div>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant">
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">ID</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Pemesan</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Ruangan</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Tanggal & Waktu</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-6 font-body-sm text-on-surface-variant">#{{ $booking->id }}</td>
                            <td class="py-4 px-6">
                                <span class="font-label-md text-on-surface block">{{ $booking->user->name }}</span>
                            </td>
                            <td class="py-4 px-6 font-body-sm text-on-surface">{{ $booking->room->name }}</td>
                            <td class="py-4 px-6 font-body-sm text-on-surface">
                                <span class="block">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</span>
                                <span class="text-on-surface-variant text-xs">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                            </td>
                            <td class="py-4 px-6">
                                @php $badge = $booking->statusBadge(); @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm {{ $badge['class'] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $badge['label'] ?? ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest rounded-md inline-block">
                                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-on-surface-variant">
                                Belum ada riwayat pemesanan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($bookings->hasPages())
            <div class="px-6 py-4 border-t border-outline-variant">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
