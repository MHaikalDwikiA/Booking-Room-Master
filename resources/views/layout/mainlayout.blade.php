<!DOCTYPE html>
<html lang="id">
<head>
    @include('layout.partials.head')
</head>
<body class="bg-background text-on-background font-body-base antialiased flex min-h-screen">

    {{-- SIDEBAR NAVIGATION --}}
    @include('layout.partials.nav')

    {{-- MAIN CONTENT WRAPPER --}}
    <div class="flex-1 md:ml-64 flex flex-col min-h-screen">

        <!-- Top App Bar -->
        @include('layout.partials.header')

        <!-- Flash Messages -->
        @include('components.alert')

        <!-- Page Content -->
        <main class="flex-1 p-container-padding bg-background overflow-y-auto">
            @yield('content')
        </main>
    </div>

    @include('components.modal-confirm')
    @include('layout.partials.footer-scripts')
</body>
</html>
