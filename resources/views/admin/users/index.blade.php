@extends('layout.mainlayout')

@section('title', 'Kelola User')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="font-h2 text-h2 text-on-surface">Kelola Pengguna</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Manajemen akun user dan admin sistem.</p>
        </div>
        <div class="flex items-center gap-3">
            {{-- Search --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm">search</span>
                <input class="pl-10 pr-4 py-2 bg-surface-container border border-outline-variant rounded-lg font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary w-56 placeholder:text-outline"
                       placeholder="Cari nama ..."
                       type="text" name="search" value="{{ request('search') }}"/>
            </form>
            <a href="{{ route('admin.users.create') }}"
               class="flex items-center gap-2 bg-primary hover:bg-on-primary-fixed-variant text-on-primary px-4 py-2 rounded-lg font-label-md text-label-md shadow-sm transition-all">
                <span class="material-symbols-outlined text-[18px]">person_add</span>
                Tambah User
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container border-b border-outline-variant">
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">User</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Role</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Total Booking</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant">Status</th>
                        <th class="py-4 px-6 font-label-caps text-label-caps text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/40">
                    @forelse($users as $user)
                        <tr class="hover:bg-surface-container-low transition-colors group">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-label-md text-label-md font-bold shrink-0">
                                        {{ $user->initials() }}
                                    </div>
                                    <div>
                                        <p class="font-label-md text-label-md text-on-surface font-semibold">{{ $user->name }}</p>
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $user->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label-caps text-label-caps
                                    {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-body-sm text-body-sm text-on-surface-variant">
                                {{ $user->bookings_count }} booking
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full font-label-caps text-label-caps
                                    {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $user->status === 'active' ? 'bg-green-600' : 'bg-red-500' }}"></span>
                                    {{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="p-1.5 text-on-surface-variant hover:text-primary hover:bg-surface-container-high rounded-md transition-colors"
                                       title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    {{-- Toggle Status --}}
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="p-1.5 text-on-surface-variant hover:text-{{ $user->isActive() ? 'orange' : 'green' }}-600 hover:bg-surface-container-high rounded-md transition-colors"
                                                    title="{{ $user->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <span class="material-symbols-outlined text-[20px]">
                                                    {{ $user->isActive() ? 'block' : 'check_circle' }}
                                                </span>
                                            </button>
                                        </form>
                                        {{-- Hapus --}}
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              data-confirm="Apakah Anda yakin ingin menghapus user ini? Semua data terkait user ini akan ikut terhapus."
                                              data-confirm-title="Hapus User?"
                                              data-confirm-text="Ya, Hapus"
                                              data-context-1="{{ $user->name }} ({{ $user->email }})"
                                              data-context-2="Role: {{ ucfirst($user->role) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="p-1.5 text-on-surface-variant hover:text-error hover:bg-error-container rounded-md transition-colors"
                                                    title="Hapus">
                                                <span class="material-symbols-outlined text-[20px]">delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-16 text-center">
                                <span class="material-symbols-outlined text-[48px] block mb-3 text-outline-variant">group</span>
                                <p class="font-body-base text-body-base text-on-surface-variant">Belum ada user terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="bg-surface-container px-6 py-4 border-t border-outline-variant flex items-center justify-between">
                <span class="font-body-sm text-body-sm text-on-surface-variant">
                    Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} user
                </span>
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
