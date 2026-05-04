@extends('layout.errorlayout')
@section('title', '404 Not Found')
@section('content')
    <div class="mb-6 bg-blue-50 w-24 h-24 rounded-full flex items-center justify-center">
        <span class="material-symbols-outlined text-5xl text-blue-600">sentiment_dissatisfied</span>
    </div>
    <h1 class="text-4xl font-bold text-slate-800 mb-2">404</h1>
    <h2 class="text-xl font-semibold text-slate-600 mb-4">Halaman Tidak Ditemukan</h2>
    <p class="text-slate-500 mb-8 leading-relaxed">
        Maaf, halaman yang Anda cari tidak dapat ditemukan atau mungkin telah dipindahkan.
    </p>
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">home</span>
        Kembali ke Beranda
    </a>
@endsection
