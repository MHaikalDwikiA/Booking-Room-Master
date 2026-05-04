@extends('layout.mainlayout')

@section('title', 'Edit Booking')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="font-h1 text-h1 text-on-surface mb-2">Edit Booking</h1>
        <p class="font-body-base text-body-base text-on-surface-variant">Perbarui detail booking Anda (hanya untuk booking yang masih <strong>Pending</strong>).</p>
    </div>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="p-lg border-b border-outline-variant bg-surface-container-low/50">
            <h2 class="font-h3 text-h3 text-on-surface">Detail Pemesanan</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Ruangan: <strong>{{ $booking->room->name }}</strong></p>
        </div>

        <form class="p-lg flex flex-col gap-md" method="POST" action="{{ route('bookings.update', $booking) }}">
            @csrf @method('PUT')

            {{-- Tanggal --}}
            <div class="flex flex-col gap-xs">
                <label class="font-label-md text-label-md text-on-surface" for="date">Tanggal <span class="text-error">*</span></label>
                <input class="w-full bg-surface-container-lowest border {{ $errors->has('date') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                       id="date" name="date" type="date"
                       value="{{ old('date', $booking->date->format('Y-m-d')) }}"
                       min="{{ date('Y-m-d') }}" required/>
                @error('date')<p class="text-error font-body-sm text-body-sm flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">error</span>{{ $message }}</p>@enderror
            </div>

            {{-- Waktu --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-md">
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="start_time">Waktu Mulai <span class="text-error">*</span></label>
                    <input class="w-full bg-surface-container-lowest border {{ $errors->has('start_time') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                           id="start_time" name="start_time" type="time"
                           value="{{ old('start_time', $booking->start_time) }}" required/>
                    @error('start_time')<p class="text-error font-body-sm text-body-sm">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-xs">
                    <label class="font-label-md text-label-md text-on-surface" for="end_time">Waktu Selesai <span class="text-error">*</span></label>
                    <input class="w-full bg-surface-container-lowest border {{ $errors->has('end_time') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                           id="end_time" name="end_time" type="time"
                           value="{{ old('end_time', $booking->end_time) }}" required/>
                    @error('end_time')<p class="text-error font-body-sm text-body-sm">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Keperluan --}}
            <div class="flex flex-col gap-xs">
                <label class="font-label-md text-label-md text-on-surface" for="purpose">Keperluan / Agenda <span class="text-error">*</span></label>
                <input class="w-full bg-surface-container-lowest border {{ $errors->has('purpose') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                       id="purpose" name="purpose" type="text"
                       value="{{ old('purpose', $booking->purpose) }}"
                       required maxlength="500"/>
                @error('purpose')<p class="text-error font-body-sm text-body-sm flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">error</span>{{ $message }}</p>@enderror
            </div>

            {{-- Catatan --}}
            <div class="flex flex-col gap-xs">
                <label class="font-label-md text-label-md text-on-surface" for="note">Catatan Tambahan</label>
                <textarea class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all resize-none"
                          id="note" name="note" rows="3">{{ old('note', $booking->note) }}</textarea>
            </div>

            {{-- Buttons --}}
            <div class="flex items-center justify-end gap-sm mt-xl pt-lg border-t border-outline-variant">
                <a href="{{ route('bookings.show', $booking) }}"
                   class="px-6 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">
                    Batal
                </a>
                <button class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-on-primary-fixed-variant transition-colors shadow-sm" type="submit">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
