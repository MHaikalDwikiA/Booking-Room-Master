@extends('layout.mainlayout')

@section('title', 'Kelola Ruangan')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- ===== Page Header ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md mb-8">
        <div>
            <h2 class="font-h2 text-h2 text-on-surface">Daftar Ruangan</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Kelola ketersediaan, fasilitas, dan detail ruang rapat.</p>
        </div>
        <div class="flex items-center gap-sm">
            {{-- Search --}}
            <form method="GET" action="{{ route('admin.rooms.index') }}" class="relative hidden sm:block">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
                <input class="pl-10 pr-4 py-2 bg-surface-container-highest border border-outline-variant rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all w-64 placeholder:text-outline"
                       placeholder="Cari ruangan..."
                       type="text"
                       name="search"
                       value="{{ request('search') }}"
                       oninput="this.form.submit()"/>
            </form>
            {{-- Add Room Button --}}
            <a href="{{ route('admin.rooms.create') }}"
               class="flex items-center gap-2 bg-primary hover:bg-on-primary-fixed-variant text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md shadow-sm transition-all active:scale-95">
                <span class="material-symbols-outlined text-[18px]">add</span>
                Tambah Ruangan
            </a>
        </div>
    </div>

    {{-- ===== Table Container ===== --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant">
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Nama Ruangan</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Lantai</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Kapasitas</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Fasilitas Utama</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant whitespace-nowrap">Status</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-variant">
                    @forelse($rooms as $room)
                        <tr class="hover:bg-surface-container-low transition-colors group">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-md bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined">meeting_room</span>
                                    </div>
                                    <span class="font-label-md text-label-md text-on-surface">{{ $room->name }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ $room->floor ?? '-' }}
                            </td>
                            <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ $room->capacity }} Orang
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $decoded = json_decode($room->facilities, true);
                                    $facilitiesList = is_array($decoded) ? collect($decoded)->pluck('name')->toArray() : array_filter(array_map('trim', explode(',', $room->facilities)));
                                @endphp
                                @if(!empty($facilitiesList))
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach(array_slice($facilitiesList, 0, 2) as $facility)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-variant text-on-surface-variant font-label-caps text-[10px]">
                                                {{ trim($facility) }}
                                            </span>
                                        @endforeach
                                        @if(count($facilitiesList) > 2)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-variant text-on-surface-variant font-label-caps text-[10px]">
                                                +{{ count($facilitiesList) - 2 }}
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-on-surface-variant font-body-sm text-body-sm">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $statusConfig = [
                                        'available'    => ['#E6F4EA', '#137333', 'Tersedia'],
                                        'occupied'     => ['#FCE8E6', '#C5221F', 'Digunakan'],
                                        'maintenance'  => ['#FEF7E0', '#E37400', 'Maintenance'],
                                    ];
                                    [$bg, $fg, $label] = $statusConfig[$room->status] ?? ['#F1F3F4', '#5F6368', ucfirst($room->status)];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-md text-label-md"
                                      style="background-color: {{ $bg }}; color: {{ $fg }}">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $fg }}"></span>
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.rooms.show', $room->id) }}"
                                       class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest rounded-md transition-colors"
                                       title="Detail">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    <a href="{{ route('admin.rooms.edit', $room->id) }}"
                                       class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container-highest rounded-md transition-colors"
                                       title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room->id) }}"
                                          data-confirm="Apakah Anda yakin ingin menghapus ruangan ini? Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-title="Hapus Ruangan?"
                                          data-confirm-text="Ya, Hapus"
                                          data-context-1="{{ $room->name }}"
                                          data-context-2="Kapasitas: {{ $room->capacity }} Orang">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container rounded-md transition-colors"
                                                title="Hapus">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center">
                                <span class="material-symbols-outlined text-[48px] block mb-3 text-outline-variant">meeting_room</span>
                                <p class="font-body-base text-body-base text-on-surface-variant mb-4">Belum ada ruangan yang terdaftar.</p>
                                <a href="{{ route('admin.rooms.create') }}"
                                   class="inline-flex items-center gap-2 bg-primary text-on-primary px-5 py-2 rounded-lg font-label-md text-label-md hover:bg-on-primary-fixed-variant transition-colors">
                                    <span class="material-symbols-outlined text-[18px]">add</span>
                                    Tambah Ruangan Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($rooms->hasPages())
            <div class="bg-surface-container px-6 py-4 border-t border-outline-variant flex items-center justify-between">
                <span class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan {{ $rooms->firstItem() }} hingga {{ $rooms->lastItem() }} dari {{ $rooms->total() }} ruangan
                </span>
                <div class="flex items-center gap-1">
                    @if($rooms->onFirstPage())
                        <button class="p-1 rounded text-on-surface-variant hover:bg-surface-variant disabled:opacity-50" disabled>
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>
                    @else
                        <a href="{{ $rooms->previousPageUrl() }}" class="p-1 rounded text-on-surface-variant hover:bg-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </a>
                    @endif

                    @foreach($rooms->getUrlRange(1, $rooms->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                           class="w-8 h-8 rounded font-label-md text-label-md flex items-center justify-center transition-colors
                                  {{ $page == $rooms->currentPage() ? 'bg-primary text-on-primary' : 'text-on-surface hover:bg-surface-variant' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    @if($rooms->hasMorePages())
                        <a href="{{ $rooms->nextPageUrl() }}" class="p-1 rounded text-on-surface-variant hover:bg-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </a>
                    @else
                        <button class="p-1 rounded text-on-surface-variant opacity-50 cursor-not-allowed" disabled>
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
