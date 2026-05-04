<!DOCTYPE html>
<html lang="id">
<head>
    @include('layout.partials.head')
</head>
<body class="bg-surface-container-low text-on-background font-body-base antialiased flex min-h-screen items-center justify-center">
    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow-sm border border-slate-200 text-center flex flex-col items-center">
        @yield('content')
    </div>
    @include('layout.partials.footer-scripts')
</body>
</html>
