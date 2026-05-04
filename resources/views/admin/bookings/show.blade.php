@extends('layout.mainlayout')

@section('title', 'Detail Pemesanan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.bookings.index') }}" class="text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[24px]">arrow_back</span>
        </a>
        <h1 class="font-h2 text-h2 text-on-surface">Detail Pemesanan</h1>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-6">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-h3 text-h3 text-on-surface mb-4">Informasi Ruangan</h3>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Ruangan</span>
                        <span class="font-body-md text-body-md text-on-surface font-semibold">{{ $booking->room->name }}</span>
                    </div>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Kapasitas / Lantai</span>
                        <span class="font-body-md text-body-md text-on-surface">{{ $booking->room->capacity }} Orang / {{ $booking->room->floor ?? '-' }}</span>
                    </div>
                </div>
                
                <div>
                    <h3 class="font-h3 text-h3 text-on-surface mb-4">Detail Waktu</h3>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Tanggal</span>
                        <span class="font-body-md text-body-md text-on-surface">{{ \Carbon\Carbon::parse($booking->date)->format('l, d F Y') }}</span>
                    </div>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Waktu</span>
                        <span class="font-body-md text-body-md text-on-surface">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} s/d {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                    </div>
                </div>
            </div>

            <hr class="border-outline-variant my-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-h3 text-h3 text-on-surface mb-4">Informasi Pemesan</h3>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Nama</span>
                        <span class="font-body-md text-body-md text-on-surface">{{ $booking->user->name }}</span>
                    </div>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Username / Email</span>
                        <span class="font-body-md text-body-md text-on-surface">{{ $booking->user->username }}</span>
                    </div>
                </div>
                
                <div>
                    <h3 class="font-h3 text-h3 text-on-surface mb-4">Tujuan Pemesanan</h3>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Kegiatan</span>
                        <p class="font-body-md text-body-md text-on-surface">{{ $booking->purpose }}</p>
                    </div>
                    <div class="mb-4">
                        <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Catatan Khusus</span>
                        <p class="font-body-md text-body-md text-on-surface">{{ $booking->note ?? '-' }}</p>
                    </div>
                </div>
            </div>
            
            <hr class="border-outline-variant my-6">

            <div>
                <h3 class="font-h3 text-h3 text-on-surface mb-4">Status Pemesanan</h3>
                <div class="mb-4">
                    <span class="block text-on-surface-variant font-label-sm text-label-sm mb-2">Status Saat Ini</span>
                    @php $badge = $booking->statusBadge(); @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full font-label-md text-label-md {{ $badge['class'] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $badge['label'] ?? ucfirst($booking->status) }}
                    </span>
                </div>
                @if($booking->isRejected() && $booking->rejection_reason)
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <span class="block text-red-700 font-label-sm text-label-sm mb-1">Alasan Penolakan</span>
                        <p class="text-red-900 font-body-md">{{ $booking->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($booking->isPending())
        <div class="flex gap-4">
            <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="flex-1">
                @csrf
                @method('PATCH')
                <button type="submit" class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition-colors font-label-lg flex justify-center items-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span> Setujui Pemesanan
                </button>
            </form>
            
            <button onclick="document.getElementById('reject-modal').classList.remove('hidden')" class="flex-1 bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 transition-colors font-label-lg flex justify-center items-center gap-2">
                <span class="material-symbols-outlined">cancel</span> Tolak Pemesanan
            </button>
        </div>

        {{-- Reject Modal --}}
        <div id="reject-modal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
            <div class="bg-surface-container-lowest w-full max-w-md rounded-xl p-6 shadow-lg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-h3 text-h3 text-on-surface">Tolak Pemesanan</h3>
                    <button onclick="document.getElementById('reject-modal').classList.add('hidden')" class="text-on-surface-variant hover:text-on-surface">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label class="block text-on-surface font-label-sm text-label-sm mb-1">Alasan Penolakan</label>
                        <textarea name="rejection_reason" required rows="3" class="w-full border border-outline-variant rounded-lg p-2 focus:ring-primary focus:border-primary" placeholder="Tuliskan alasan penolakan..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" class="px-4 py-2 border border-outline-variant rounded-lg text-on-surface hover:bg-surface-variant transition-colors">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Konfirmasi Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
