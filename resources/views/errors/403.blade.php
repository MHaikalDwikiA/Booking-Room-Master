@extends('layout.errorlayout')
@section('title', '403 Forbidden')
@section('content')
    <div class="mb-6 bg-orange-50 w-24 h-24 rounded-full flex items-center justify-center">
        <span class="material-symbols-outlined text-5xl text-orange-600">lock</span>
    </div>
    <h1 class="text-4xl font-bold text-slate-800 mb-2">403</h1>
    <h2 class="text-xl font-semibold text-slate-600 mb-4">Akses Ditolak</h2>
    <p class="text-slate-500 mb-8 leading-relaxed">
        Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
    </p>
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">home</span>
        Kembali ke Beranda
    </a>
@endsection
