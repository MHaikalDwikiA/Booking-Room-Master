@extends('layout.mainlayout')

@section('title', 'Detail Ruangan: ' . $room->name)

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.rooms.index') }}" class="text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[24px]">arrow_back</span>
            </a>
            <h1 class="font-h2 text-h2 text-on-surface">Detail Ruangan</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.rooms.edit', $room->id) }}" class="bg-secondary text-on-secondary px-4 py-2 rounded-lg hover:bg-secondary-hover transition-colors font-label-md flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">edit</span> Edit
            </a>
            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST"
                  data-confirm="Apakah Anda yakin ingin menghapus ruangan ini? Tindakan ini tidak dapat dibatalkan."
                  data-confirm-title="Hapus Ruangan?"
                  data-confirm-text="Ya, Hapus"
                  data-context-1="{{ $room->name }}"
                  data-context-2="Kapasitas: {{ $room->capacity }} Orang">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-error text-white px-4 py-2 rounded-lg hover:bg-error-hover transition-colors font-label-md flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-8 grid grid-cols-1 md:grid-cols-3">
        <div class="md:col-span-1 border-b md:border-b-0 md:border-r border-outline-variant">
            @if($room->image)
                <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="w-full h-full object-cover min-h-[250px]">
            @else
                <div class="w-full h-full min-h-[250px] bg-surface-container-high flex items-center justify-center">
                    <span class="material-symbols-outlined text-[64px] text-outline-variant">meeting_room</span>
                </div>
            @endif
        </div>
        <div class="md:col-span-2 p-6">
            <h2 class="font-h2 text-h2 text-on-surface mb-4">{{ $room->name }}</h2>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Status</span>
                    @php
                        $statusConfig = [
                            'available'    => ['#E6F4EA', '#137333', 'Tersedia'],
                            'used'         => ['#FCE8E6', '#C5221F', 'Digunakan'],
                            'maintenance'  => ['#FEF7E0', '#E37400', 'Maintenance'],
                        ];
                        [$bg, $fg, $label] = $statusConfig[$room->status] ?? ['#F1F3F4', '#5F6368', ucfirst($room->status)];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-sm text-label-sm" style="background-color: {{ $bg }}; color: {{ $fg }}">
                        {{ $label }}
                    </span>
                </div>
                <div>
                    <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Kapasitas</span>
                    <span class="font-body-md text-body-md text-on-surface">{{ $room->capacity }} Orang</span>
                </div>
                <div>
                    <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Lantai</span>
                    <span class="font-body-md text-body-md text-on-surface">{{ $room->floor ?? '-' }}</span>
                </div>
            </div>

            <div class="mb-6">
                <span class="block text-on-surface-variant font-label-sm text-label-sm mb-1">Deskripsi</span>
                <p class="font-body-base text-body-base text-on-surface">{{ $room->description ?? '-' }}</p>
            </div>

            <div>
                <span class="block text-on-surface-variant font-label-sm text-label-sm mb-2">Fasilitas</span>
                <div class="flex flex-wrap gap-2">
                    @forelse($room->facilities as $facility)
                        <span class="bg-surface-variant text-on-surface-variant px-3 py-1 rounded-lg font-label-sm text-label-sm">
                            {{ $facility->name }}
                        </span>
                    @empty
                        <span class="text-on-surface-variant font-body-sm text-body-sm">-</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Jadwal / Riwayat Pemesanan Terkini --}}
    <h3 class="font-h3 text-h3 text-on-surface mb-4">Pemesanan Terkini</h3>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container border-b border-outline-variant">
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Tanggal</th>
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Waktu</th>
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Pemesan</th>
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-variant">
                @forelse($recentBookings as $booking)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                        <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</td>
                        <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">{{ $booking->user->name }}</td>
                        <td class="py-4 px-6">
                            @php $badge = $booking->statusBadge(); @endphp
                            <span class="px-2 py-1 rounded-full font-label-sm text-label-sm {{ $badge['class'] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $badge['label'] ?? ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-on-surface-variant font-body-sm text-body-sm">
                            Belum ada pemesanan untuk ruangan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
