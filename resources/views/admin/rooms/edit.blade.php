@extends('layout.mainlayout')

@section('title', 'Edit Ruangan - ' . $room->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="font-h2 text-h2 text-on-surface">Edit Ruangan</h1>
        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Perbarui informasi untuk ruangan <strong>{{ $room->name }}</strong>.</p>
    </div>

    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        @csrf @method('PUT')

        <div class="p-6 border-b border-outline-variant bg-surface-container-low/50">
            <h2 class="font-h3 text-h3 text-on-surface">Informasi Ruangan</h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Nama --}}
            <div class="md:col-span-2 flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface" for="name">Nama Ruangan <span class="text-error">*</span></label>
                <input class="w-full border {{ $errors->has('name') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                       id="name" name="name" type="text" value="{{ old('name', $room->name) }}" required/>
                @error('name')<p class="text-error font-body-sm text-body-sm">{{ $message }}</p>@enderror
            </div>

            {{-- Lantai --}}
            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface" for="floor">Lantai</label>
                <input class="w-full border border-outline-variant rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                       id="floor" name="floor" type="text" value="{{ old('floor', $room->floor) }}"/>
            </div>

            {{-- Kapasitas --}}
            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface" for="capacity">Kapasitas (Orang) <span class="text-error">*</span></label>
                <input class="w-full border {{ $errors->has('capacity') ? 'border-error' : 'border-outline-variant' }} rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                       id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', $room->capacity) }}" required/>
            </div>

            {{-- Status --}}
            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface" for="status">Status <span class="text-error">*</span></label>
                <select class="w-full border border-outline-variant rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary transition-all"
                        id="status" name="status" required>
                    @foreach(['available' => 'Tersedia', 'used' => 'Digunakan', 'maintenance' => 'Maintenance'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $room->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Gambar --}}
            <div class="flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface" for="image">Foto Ruangan</label>
                @if($room->image)
                    <div class="mb-2">
                        <img src="{{ Storage::url($room->image) }}" alt="Foto saat ini" class="h-20 w-auto rounded-lg object-cover border border-outline-variant"/>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Foto saat ini. Upload baru untuk mengganti.</p>
                    </div>
                @endif
                <input class="w-full border border-outline-variant rounded-lg px-4 py-3 font-body-sm text-body-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary transition-all file:mr-4 file:rounded file:border-0 file:bg-primary file:text-on-primary file:px-3 file:py-1 file:font-label-md file:text-label-md cursor-pointer"
                       id="image" name="image" type="file" accept="image/*"/>
            </div>

            {{-- Deskripsi --}}
            <div class="md:col-span-2 flex flex-col gap-1.5">
                <label class="font-label-md text-label-md text-on-surface" for="description">Deskripsi</label>
                <textarea class="w-full border border-outline-variant rounded-lg px-4 py-3 font-body-base text-body-base text-on-surface focus:outline-none focus:ring-2 focus:ring-primary transition-all resize-none"
                          id="description" name="description" rows="3">{{ old('description', $room->description) }}</textarea>
            </div>

            {{-- Fasilitas --}}
            @if($facilities->isNotEmpty())
                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label class="font-label-md text-label-md text-on-surface">Fasilitas</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($facilities as $facility)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                                       class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary"
                                       {{ in_array($facility->id, old('facilities', $selectedFacilities)) ? 'checked' : '' }}>
                                <span class="font-body-sm text-body-sm text-on-surface">{{ $facility->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Buttons --}}
        <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-end gap-3 bg-surface-container-low/30">
            <a href="{{ route('admin.rooms.index') }}"
               class="px-6 py-2.5 rounded-lg border border-outline-variant text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-low transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-lg bg-primary text-on-primary font-label-md text-label-md hover:bg-on-primary-fixed-variant transition-colors shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
