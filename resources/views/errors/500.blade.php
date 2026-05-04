@extends('layout.errorlayout')
@section('title', '500 Internal Server Error')
@section('content')
    <div class="mb-6 bg-red-50 w-24 h-24 rounded-full flex items-center justify-center">
        <span class="material-symbols-outlined text-5xl text-red-600">warning</span>
    </div>
    <h1 class="text-4xl font-bold text-slate-800 mb-2">500</h1>
    <h2 class="text-xl font-semibold text-slate-600 mb-4">Kesalahan Server</h2>
    <p class="text-slate-500 mb-8 leading-relaxed">
        Maaf, terjadi kesalahan pada server kami. Silakan coba beberapa saat lagi.
    </p>
    <button onclick="window.location.reload()" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">refresh</span>
        Coba Lagi
    </button>
@endsection
