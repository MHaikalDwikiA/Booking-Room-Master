@extends('layout.mainlayout')

@section('title', 'Detail User')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[24px]">arrow_back</span>
            </a>
            <h1 class="font-h2 text-h2 text-on-surface">Detail User</h1>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-secondary text-on-secondary px-4 py-2 rounded-lg hover:bg-secondary-hover transition-colors font-label-md flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">edit</span> Edit
            </a>
            @if(auth()->id() !== $user->id)
                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-surface-variant text-on-surface-variant px-4 py-2 rounded-lg hover:bg-surface-container-highest transition-colors font-label-md flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">{{ $user->isActive() ? 'block' : 'check_circle' }}</span> 
                        {{ $user->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden mb-8 p-6">
        <div class="flex items-start gap-6">
            <div class="w-20 h-20 rounded-full bg-primary-container text-on-primary-container flex justify-center items-center font-h1 text-h1 shrink-0">
                {{ $user->initials() }}
            </div>
            <div class="flex-1">
                <h2 class="font-h2 text-h2 text-on-surface mb-1">{{ $user->name }}</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mb-4">{{ $user->username }}</p>
                
                <div class="flex gap-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full font-label-sm text-label-sm {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full font-label-sm text-label-sm {{ $user->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $user->isActive() ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <h3 class="font-h3 text-h3 text-on-surface mb-4">Riwayat Pemesanan ({{ $user->bookings_count ?? 0 }})</h3>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container border-b border-outline-variant">
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Tanggal</th>
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Ruangan</th>
                    <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-variant">
                @forelse($recentBookings as $booking)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">
                            <span class="block">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</span>
                            <span class="text-on-surface-variant text-xs">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
                        </td>
                        <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface">{{ $booking->room->name }}</td>
                        <td class="py-4 px-6">
                            @php $badge = $booking->statusBadge(); @endphp
                            <span class="px-2.5 py-1 rounded-full font-label-sm text-label-sm {{ $badge['class'] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $badge['label'] ?? ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-on-surface-variant font-body-sm text-body-sm">
                            User ini belum pernah melakukan pemesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
