@if(session('success'))
    <div class="mx-6 mt-4 bg-green-100 border border-green-300 text-green-800 rounded-lg px-4 py-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-green-600">check_circle</span>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mx-6 mt-4 bg-red-100 border border-red-300 text-red-800 rounded-lg px-4 py-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-red-600">error</span>
        {{ session('error') }}
    </div>
@endif
