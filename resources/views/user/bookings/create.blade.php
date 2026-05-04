@extends('layout.mainlayout')

@section('title', 'Form Booking - ' . $room->name)

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mb-2">
            <a href="{{ route('rooms.index') }}" class="hover:text-primary transition-colors">Daftar Ruangan</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>{{ $room->name }}</span>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-surface">Booking</span>
        </div>
        <h1 class="font-h1 text-h1 text-on-surface mb-2">Form Booking Ruangan</h1>
        <p class="font-body-base text-body-base text-on-surface-variant">Lengkapi data di bawah untuk mengonfirmasi pemesanan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">

        {{-- ===== MAIN FORM ===== --}}
        <div class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
            <div class="p-lg border-b border-outline-variant bg-surface-container-low/50">
                <h2 class="font-h3 text-h3 text-on-surface">Detail Pemesanan</h2>
            </div>

            <form class="p-lg flex flex-col gap-md" method="POST" action="{{ route('bookings.store') }}">
                @csrf
                <input type="hidden" name="room_id" value="{{ $room->id }}">

                {{-- Ruangan (readonly) --}}
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface">Ruangan</label>
                    <div class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">meeting_room</span>
                        {{ $room->name }}
                        @if($room->floor)
                            <span class="text-outline">({{ $room->floor }})</span>
                        @endif
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Ruangan dipilih dari halaman sebelumnya.</p>
                </div>

                {{-- Tanggal --}}
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="date">Tanggal <span class="text-error">*</span></label>
                    <input class="w-full bg-surface-container-lowest border {{ $errors->has('date') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                           id="date" name="date" type="date"
                           value="{{ old('date') }}"
                           min="{{ date('Y-m-d') }}" required/>
                    @error('date')
                        <p class="flex items-center gap-1 text-error font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-[16px]">error</span>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Waktu --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                    <div class="flex flex-col gap-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="start_time">Waktu Mulai <span class="text-error">*</span></label>
                        <input class="w-full bg-surface-container-lowest border {{ $errors->has('start_time') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                               id="start_time" name="start_time" type="time"
                               value="{{ old('start_time') }}" required/>
                        @error('start_time')<p class="text-error font-body-sm text-body-sm">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="font-label-md text-label-md text-on-surface" for="end_time">Waktu Selesai <span class="text-error">*</span></label>
                        <input class="w-full bg-surface-container-lowest border {{ $errors->has('end_time') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                               id="end_time" name="end_time" type="time"
                               value="{{ old('end_time') }}" required/>
                        @error('end_time')<p class="text-error font-body-sm text-body-sm">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Keperluan --}}
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="purpose">Keperluan / Agenda <span class="text-error">*</span></label>
                    <input class="w-full bg-surface-container-lowest border {{ $errors->has('purpose') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                           id="purpose" name="purpose" type="text"
                           value="{{ old('purpose') }}"
                           placeholder="Contoh: Meeting Koordinasi Tim Q4"
                           required maxlength="500"/>
                    @error('purpose')
                        <p class="flex items-center gap-1 text-error font-body-sm text-body-sm">
                            <span class="material-symbols-outlined text-[16px]">error</span>{{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Catatan (opsional) --}}
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="note">
                        Catatan Tambahan <span class="text-outline font-body-sm">(opsional)</span>
                    </label>
                    <textarea class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all resize-none"
                              id="note" name="note" rows="3"
                              placeholder="Permintaan khusus, persiapan, dll.">{{ old('note') }}</textarea>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-sm mt-xl pt-lg border-t border-outline-variant">
                    <a href="{{ url()->previous() }}"
                       class="px-6 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">
                        Batal
                    </a>
                    <button class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-on-primary-fixed-variant transition-colors shadow-sm"
                            type="submit">
                        Konfirmasi Pemesanan
                    </button>
                </div>
            </form>
        </div>

        {{-- ===== ROOM SUMMARY CARD ===== --}}
        <div class="lg:col-span-4 flex flex-col gap-md sticky top-20">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="h-48 w-full bg-surface-container-high relative">
                    <img alt="{{ $room->name }}" class="w-full h-full object-cover" src="{{ $room->imageUrl() }}"/>
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full border border-outline-variant">
                        <span class="font-label-caps text-label-caps text-primary">
                            {{ $room->isAvailable() ? 'Tersedia' : ucfirst($room->status) }}
                        </span>
                    </div>
                </div>
                <div class="p-lg flex flex-col gap-4">
                    <div>
                        <h3 class="font-h3 text-h3 text-on-surface mb-1">{{ $room->name }}</h3>
                        @if($room->floor)
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                {{ $room->floor }}
                            </p>
                        @endif
                    </div>
                    <div class="flex flex-col gap-3 py-4 border-y border-outline-variant">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
                                <span class="material-symbols-outlined text-[18px]">group</span>
                            </div>
                            <div>
                                <span class="font-label-md text-label-md text-on-surface block">Kapasitas</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant">Maks. {{ $room->capacity }} Orang</span>
                            </div>
                        </div>
                        @if($room->facilities->isNotEmpty())
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">tv</span>
                                </div>
                                <div>
                                    <span class="font-label-md text-label-md text-on-surface block">Fasilitas</span>
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($room->facilities as $facility)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-variant text-on-surface-variant text-[10px] font-medium">
                                                {{ $facility->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="bg-surface-container rounded-lg p-4">
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Pastikan ruangan ditinggalkan dalam keadaan rapi dan matikan semua peralatan elektronik setelah selesai.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
