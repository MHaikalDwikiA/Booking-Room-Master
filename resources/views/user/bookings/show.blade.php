@extends('layout.mainlayout')

@section('title', 'Detail Booking')

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-on-surface-variant font-body-sm text-body-sm mb-6">
        <a href="{{ route('bookings.index') }}" class="hover:text-primary transition-colors">Booking Saya</a>
        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
        <span class="text-on-surface">Detail #{{ $booking->id }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===== DETAIL UTAMA ===== --}}
        <div class="lg:col-span-2 flex flex-col gap-4">
            {{-- Header Card --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="font-h2 text-h2 text-on-surface">{{ $booking->room->name }}</h1>
                        @if($booking->room->floor)
                            <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                {{ $booking->room->floor }}
                            </p>
                        @endif
                    </div>
                    @php $badge = $booking->statusBadge(); @endphp
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full font-label-md text-label-md {{ $badge['class'] }}">
                        {{ $badge['label'] }}
                    </span>
                </div>
            </div>

            {{-- Info Grid --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-6">
                <h2 class="font-h3 text-h3 text-on-surface mb-4">Informasi Booking</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary-fixed/50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">calendar_today</span>
                        </div>
                        <div>
                            <p class="font-label-caps text-label-caps text-on-surface-variant">Tanggal</p>
                            <p class="font-label-md text-label-md text-on-surface mt-0.5">
                                {{ $booking->date->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary-fixed/50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">schedule</span>
                        </div>
                        <div>
                            <p class="font-label-caps text-label-caps text-on-surface-variant">Waktu</p>
                            <p class="font-label-md text-label-md text-on-surface mt-0.5">
                                {{ $booking->start_time }} – {{ $booking->end_time }}
                                <span class="text-on-surface-variant font-body-sm">({{ $booking->duration() }})</span>
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 sm:col-span-2">
                        <div class="w-10 h-10 rounded-lg bg-primary-fixed/50 flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">description</span>
                        </div>
                        <div>
                            <p class="font-label-caps text-label-caps text-on-surface-variant">Keperluan</p>
                            <p class="font-body-base text-body-base text-on-surface mt-0.5">{{ $booking->purpose }}</p>
                        </div>
                    </div>
                    @if($booking->note)
                        <div class="flex items-start gap-3 sm:col-span-2">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-on-surface-variant">sticky_note_2</span>
                            </div>
                            <div>
                                <p class="font-label-caps text-label-caps text-on-surface-variant">Catatan</p>
                                <p class="font-body-sm text-body-sm text-on-surface mt-0.5">{{ $booking->note }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Alasan penolakan --}}
            @if($booking->isRejected() && $booking->rejection_reason)
                <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-red-600 shrink-0">cancel</span>
                        <div>
                            <p class="font-label-md text-label-md text-red-700 font-semibold">Alasan Penolakan</p>
                            <p class="font-body-sm text-body-sm text-red-600 mt-1">{{ $booking->rejection_reason }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('bookings.index') }}"
                   class="px-5 py-2.5 rounded-lg border border-outline-variant text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Kembali
                </a>

                @if($booking->canEdit())
                    <a href="{{ route('bookings.edit', $booking) }}"
                       class="px-5 py-2.5 rounded-lg border border-blue-600 text-blue-600 font-label-md text-label-md hover:bg-blue-50 transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">edit</span>
                        Edit
                    </a>
                @endif

                @if($booking->canCancel())
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                          data-confirm="Apakah Anda yakin ingin membatalkan booking ini? Tindakan ini tidak dapat dibatalkan."
                          data-confirm-title="Batalkan Pemesanan?"
                          data-confirm-text="Ya, Batalkan"
                          data-context-1="{{ $booking->room->name }}"
                          data-context-2="{{ \Carbon\Carbon::parse($booking->date)->translatedFormat('l, d F Y') }} ({{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }} WIB)">
                        @csrf @method('PATCH')
                        <button type="submit"
                                class="px-5 py-2.5 rounded-lg border border-red-600 text-red-600 font-label-md text-label-md hover:bg-red-50 transition-colors flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">cancel</span>
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- ===== SIDEBAR ===== --}}
        <div class="flex flex-col gap-4">
            {{-- Room Card --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="h-40 bg-surface-container-high">
                    <img src="{{ $booking->room->imageUrl() }}" alt="{{ $booking->room->name }}"
                         class="w-full h-full object-cover"/>
                </div>
                <div class="p-4">
                    <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">Fasilitas Ruangan</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($booking->room->facilities as $facility)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-variant text-on-surface-variant font-label-caps text-[10px]">
                                {{ $facility->name }}
                            </span>
                        @endforeach
                        @if($booking->room->facilities->isEmpty())
                            <span class="text-on-surface-variant font-body-sm text-body-sm">-</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Booking Meta --}}
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-4">
                <p class="font-label-caps text-label-caps text-on-surface-variant mb-3">Informasi Lain</p>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">ID Booking</span>
                        <span class="font-label-md text-label-md text-on-surface">#{{ $booking->id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Dibuat</span>
                        <span class="font-body-sm text-body-sm text-on-surface">{{ $booking->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                    @if($booking->approved_at)
                        <div class="flex justify-between">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Diproses</span>
                            <span class="font-body-sm text-body-sm text-on-surface">{{ $booking->approved_at->translatedFormat('d M Y') }}</span>
                        </div>
                    @endif
                    @if($booking->approvedByUser)
                        <div class="flex justify-between">
                            <span class="font-body-sm text-body-sm text-on-surface-variant">Oleh Admin</span>
                            <span class="font-body-sm text-body-sm text-on-surface">{{ $booking->approvedByUser->name }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
