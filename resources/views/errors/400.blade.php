@extends('layout.errorlayout')
@section('title', '400 Bad Request')
@section('content')
    <div class="mb-6 bg-red-50 w-24 h-24 rounded-full flex items-center justify-center">
        <span class="material-symbols-outlined text-5xl text-red-600">error</span>
    </div>
    <h1 class="text-4xl font-bold text-slate-800 mb-2">400</h1>
    <h2 class="text-xl font-semibold text-slate-600 mb-4">Bad Request</h2>
    <p class="text-slate-500 mb-8 leading-relaxed">
        Permintaan yang Anda kirimkan tidak valid atau tidak dapat diproses oleh server.
    </p>
    <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition-colors shadow-sm">
        <span class="material-symbols-outlined text-sm">arrow_back</span>
        Kembali
    </a>
@endsection
