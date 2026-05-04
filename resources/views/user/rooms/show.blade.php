@extends('layout.mainlayout')

@section('title', 'Detail Ruangan: ' . $room->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('rooms.index') }}" class="text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[24px]">arrow_back</span>
        </a>
        <h1 class="font-h1 text-h1 text-on-surface">{{ $room->name }}</h1>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-8">
        @if($room->image)
            <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}" class="w-full h-80 object-cover">
        @else
            <div class="w-full h-80 bg-surface-container-high flex items-center justify-center">
                <span class="material-symbols-outlined text-[96px] text-outline-variant">meeting_room</span>
            </div>
        @endif

        <div class="p-6">
            <div class="flex items-center gap-4 mb-6">
                @if($room->status === 'available')
                    <div class="bg-green-100 text-green-800 font-label-caps text-label-caps px-3 py-1 rounded-full">Tersedia</div>
                @else
                    <div class="bg-red-100 text-red-700 font-label-caps text-label-caps px-3 py-1 rounded-full">Tidak Tersedia</div>
                @endif
                <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                    <span class="material-symbols-outlined text-[20px]">group</span> {{ $room->capacity }} Orang
                </div>
                <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                    <span class="material-symbols-outlined text-[20px]">layers</span> {{ $room->floor ?? 'Tidak diketahui' }}
                </div>
            </div>

            <div class="mb-8">
                <h3 class="font-h3 text-h3 text-on-surface mb-2">Deskripsi</h3>
                <p class="font-body-base text-body-base text-on-surface-variant">
                    {{ $room->description ?? 'Tidak ada deskripsi tersedia.' }}
                </p>
            </div>

            <div class="mb-8">
                <h3 class="font-h3 text-h3 text-on-surface mb-4">Fasilitas</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($room->facilities as $facility)
                        <span class="bg-surface-variant text-on-surface-variant px-3 py-1 rounded-lg font-label-sm text-label-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            {{ $facility->name }}
                        </span>
                    @empty
                        <p class="text-on-surface-variant font-body-sm text-body-sm">Belum ada fasilitas yang ditambahkan.</p>
                    @endforelse
                </div>
            </div>

            @if($room->status === 'available')
                <div class="flex justify-end pt-4 border-t border-outline-variant">
                    <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg hover:bg-primary-hover transition-colors font-label-lg flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">event_available</span>
                        Pesan Ruangan Ini
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
