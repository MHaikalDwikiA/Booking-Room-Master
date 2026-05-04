@extends('layout.mainlayout')

@section('title', 'Daftar Ruangan')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- ===== Page Header & Filter ===== --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="font-h1 text-h1 text-on-surface">Eksplorasi Ruangan</h1>
            <p class="font-body-base text-body-base text-on-surface-variant mt-1">
                Temukan dan pesan ruangan yang sesuai dengan kebutuhan Anda.
            </p>
        </div>

        {{-- Filter Section --}}
        <form method="GET" action="{{ route('rooms.index') }}"
              class="bg-surface-container-lowest border border-outline-variant rounded-xl p-2 flex items-center gap-2 shadow-sm w-full md:w-auto">
            <div class="relative flex-1 md:w-48">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">group</span>
                <select name="capacity"
                        class="w-full pl-10 pr-8 py-2 bg-transparent border-none focus:ring-0 font-body-sm text-body-sm text-on-surface appearance-none cursor-pointer"
                        onchange="this.form.submit()">
                    <option value="">Semua Kapasitas</option>
                    <option value="small" {{ request('capacity') === 'small' ? 'selected' : '' }}>1 - 10 Orang</option>
                    <option value="medium" {{ request('capacity') === 'medium' ? 'selected' : '' }}>11 - 30 Orang</option>
                    <option value="large" {{ request('capacity') === 'large' ? 'selected' : '' }}>30+ Orang</option>
                </select>
            </div>
            <div class="w-px h-6 bg-outline-variant"></div>
            <div class="relative flex-1 md:w-48">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">category</span>
                <select name="type"
                        class="w-full pl-10 pr-8 py-2 bg-transparent border-none focus:ring-0 font-body-sm text-body-sm text-on-surface appearance-none cursor-pointer"
                        onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="meeting" {{ request('type') === 'meeting' ? 'selected' : '' }}>Meeting Room</option>
                    <option value="conference" {{ request('type') === 'conference' ? 'selected' : '' }}>Conference Hall</option>
                    <option value="auditorium" {{ request('type') === 'auditorium' ? 'selected' : '' }}>Auditorium</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
                <span class="material-symbols-outlined">tune</span>
            </button>
        </form>
    </div>

    {{-- ===== Room Grid ===== --}}
    @if($rooms->isEmpty())
        <div class="text-center py-24">
            <span class="material-symbols-outlined text-[64px] block mb-4 text-outline-variant">meeting_room</span>
            <p class="font-body-base text-body-base text-on-surface-variant">Tidak ada ruangan yang tersedia dengan filter yang dipilih.</p>
            <a href="{{ route('rooms.index') }}" class="mt-4 inline-block text-primary font-label-md underline">Tampilkan semua ruangan</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mt-4">
            @foreach($rooms as $room)
                <div class="bg-surface-container-lowest rounded-xl overflow-hidden border border-outline-variant shadow-sm hover:shadow-md transition-shadow group flex flex-col">
                    {{-- Room Image --}}
                    <div class="relative h-48 overflow-hidden">
                        @if($room->image)
                            <img alt="{{ $room->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 src="{{ asset('storage/' . $room->image) }}"/>
                        @else
                            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-[64px] text-outline-variant">meeting_room</span>
                            </div>
                        @endif
                        {{-- Type Badge --}}
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-blue-600 font-label-caps text-label-caps px-2 py-1 rounded">
                            {{ $room->type ?? 'Ruangan' }}
                        </div>
                        {{-- Availability Badge --}}
                        @if($room->status === 'available')
                            <div class="absolute top-4 right-4 bg-green-100 text-green-800 font-label-caps text-label-caps px-2 py-1 rounded">
                                Tersedia
                            </div>
                        @else
                            <div class="absolute top-4 right-4 bg-red-100 text-red-700 font-label-caps text-label-caps px-2 py-1 rounded">
                                Tidak Tersedia
                            </div>
                        @endif
                    </div>

                    {{-- Room Info --}}
                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="font-h3 text-h3 text-on-surface mb-2">{{ $room->name }}</h3>
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                                <span class="material-symbols-outlined text-[18px]">group</span>
                                {{ $room->capacity }} Orang
                            </div>
                            @if($room->facilities)
                                @php
                                    $decoded = json_decode($room->facilities, true);
                                    $facilityNames = is_array($decoded) ? collect($decoded)->pluck('name')->implode(', ') : $room->facilities;
                                @endphp
                                @if($facilityNames)
                                    <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm">
                                        <span class="material-symbols-outlined text-[18px]">wifi</span>
                                        <span class="truncate max-w-[150px]">{{ $facilityNames }}</span>
                                    </div>
                                @endif
                            @endif
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-6 flex-1">
                            {{ $room->description ?? 'Tidak ada deskripsi.' }}
                        </p>
                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-4 mt-auto">
                            <a href="{{ route('rooms.show', $room->id) }}"
                               class="flex-1 py-2 px-4 rounded-lg border border-blue-600 text-blue-600 font-label-md text-label-md hover:bg-blue-50 transition-colors text-center">
                                Detail
                            </a>
                            @if($room->status === 'available')
                                <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                                   class="flex-1 py-2 px-4 rounded-lg bg-blue-600 text-white font-label-md text-label-md hover:bg-blue-700 transition-colors text-center">
                                    Pesan Sekarang
                                </a>
                            @else
                                <button disabled
                                        class="flex-1 py-2 px-4 rounded-lg bg-slate-200 text-slate-400 font-label-md text-label-md cursor-not-allowed text-center">
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($rooms->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $rooms->links() }}
            </div>
        @endif
    @endif

</div>
@endsection
