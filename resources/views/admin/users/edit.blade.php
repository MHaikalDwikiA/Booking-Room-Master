@extends('layout.mainlayout')

@section('title', 'Edit User')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[24px]">arrow_back</span>
        </a>
        <h1 class="font-h2 text-h2 text-on-surface">Edit User: {{ $user->name }}</h1>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden p-6">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-on-surface font-label-sm mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border border-outline-variant rounded-lg p-2.5 focus:ring-primary focus:border-primary @error('name') border-error @enderror">
                    @error('name') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-on-surface font-label-sm mb-1">Username / Email</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full border border-outline-variant rounded-lg p-2.5 focus:ring-primary focus:border-primary @error('username') border-error @enderror">
                    @error('username') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div class="md:col-span-2 mt-4">
                    <hr class="border-outline-variant mb-4">
                    <p class="text-sm text-on-surface-variant mb-4">Biarkan kosong jika tidak ingin mengubah password.</p>
                </div>

                <div>
                    <label class="block text-on-surface font-label-sm mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="w-full border border-outline-variant rounded-lg p-2.5 focus:ring-primary focus:border-primary @error('password') border-error @enderror">
                    @error('password') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-on-surface font-label-sm mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full border border-outline-variant rounded-lg p-2.5 focus:ring-primary focus:border-primary">
                </div>
                
                <div class="md:col-span-2 mt-2">
                    <hr class="border-outline-variant mb-4">
                </div>

                <div>
                    <label class="block text-on-surface font-label-sm mb-1">Role</label>
                    <select name="role" required class="w-full border border-outline-variant rounded-lg p-2.5 focus:ring-primary focus:border-primary">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User Biasa</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                    @error('role') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-on-surface font-label-sm mb-1">Status</label>
                    <select name="status" required class="w-full border border-outline-variant rounded-lg p-2.5 focus:ring-primary focus:border-primary">
                        <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <span class="text-error text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-outline-variant">
                <button type="submit" class="bg-primary text-on-primary px-6 py-2 rounded-lg hover:bg-primary-hover transition-colors font-label-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
