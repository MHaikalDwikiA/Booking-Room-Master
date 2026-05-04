<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Masuk - RoomReserve</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-highest": "#e1e2ed",
                        "on-surface-variant": "#434655",
                        "background": "#faf8ff",
                        "inverse-primary": "#b4c5ff",
                        "error-container": "#ffdad6",
                        "on-surface": "#191b23",
                        "on-background": "#191b23",
                        "surface-container-lowest": "#ffffff",
                        "inverse-surface": "#2e3039",
                        "surface-dim": "#d9d9e5",
                        "primary-container": "#2563eb",
                        "on-error": "#ffffff",
                        "outline": "#737686",
                        "on-primary-fixed": "#00174b",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e1e2ed",
                        "surface-container-low": "#f3f3fe",
                        "on-secondary-container": "#54647a",
                        "on-primary-fixed-variant": "#003ea8",
                        "surface-bright": "#faf8ff",
                        "error": "#ba1a1a",
                        "on-primary-container": "#eeefff",
                        "on-error-container": "#93000a",
                        "primary": "#004ac6",
                        "outline-variant": "#c3c6d7",
                        "surface-container-high": "#e7e7f3",
                        "primary-fixed-dim": "#b4c5ff",
                        "surface-container": "#ededf9",
                        "on-primary": "#ffffff",
                        "surface": "#faf8ff"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "xl": "2rem",
                        "lg": "1.5rem",
                        "xs": "0.25rem",
                        "md": "1rem",
                        "sm": "0.5rem",
                    },
                    fontFamily: {
                        "body-sm": ["Inter", "sans-serif"],
                        "label-md": ["Inter", "sans-serif"],
                        "body-base": ["Inter", "sans-serif"],
                        "h2": ["Inter", "sans-serif"],
                        "h3": ["Inter", "sans-serif"],
                        "h1": ["Inter", "sans-serif"]
                    },
                    fontSize: {
                        "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
                        "label-caps": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "600" }],
                        "body-base": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }],
                        "h2": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "h3": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
                        "h1": ["30px", { lineHeight: "38px", letterSpacing: "-0.02em", fontWeight: "700" }]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background min-h-screen flex text-on-surface">

    {{-- Left Side - Image Panel --}}
    <div class="hidden lg:flex lg:w-1/2 relative bg-surface-variant overflow-hidden">
        <img alt="Ruang Rapat Modern"
             class="absolute inset-0 w-full h-full object-cover"
             src="https://lh3.googleusercontent.com/aida-public/AB6AXuBGB0O-KpwIYRQoGyQjM1VESB0DuD4fUSidmpMrNcGADjo4L15Zo0JDKaT-zNoLmg7tQNCHMNhqM4n2dIhIhQ7bdQcHgGdGEdOjEgQQDueEvtsptO81jZA6SaZQwDTZLFZSZNytTl4pR3011sG9VoeAx5XX_7zwPKmnUGPIwes42mJXJspsMdUSVxmhVA7_mQQbRjP0UtZuU0BBTTtO9uaxhKIacLLLxRDlv4pjZonmVdFOBvel9v0FwrIOmUqmK0thH9kkY5_s1g"/>
        <div class="absolute inset-0 bg-gradient-to-t from-on-surface/90 via-on-surface/40 to-transparent flex flex-col justify-end p-12 xl:p-16">
            <div class="max-w-lg">
                <h2 class="font-h1 text-h1 text-surface-container-lowest mb-4">Ruang untuk ide-ide besar Anda.</h2>
                <p class="font-body-base text-body-base text-surface-container-highest opacity-90">
                    Sistem manajemen pemesanan ruangan yang efisien, transparan, dan terintegrasi penuh untuk produktivitas tim modern.
                </p>
            </div>
        </div>
    </div>

    {{-- Right Side - Login Form --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-8 sm:px-16 xl:px-24 bg-surface-container-lowest">
        <div class="w-full max-w-md mx-auto">
            <!-- Logo -->
            <div class="flex items-center gap-2 mb-8">
                <div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary-container" style="font-variation-settings: 'FILL' 1;">meeting_room</span>
                </div>
                <span class="font-h3 text-h3 text-on-surface">RoomReserve</span>
            </div>

            <!-- Header -->
            <div class="mb-8">
                <h1 class="font-h2 text-h2 text-on-surface mb-2">Masuk ke Akun Anda</h1>
                <p class="font-body-base text-body-base text-on-surface-variant">
                    Selamat datang kembali. Silakan masukkan kredensial Anda untuk melanjutkan ke dasbor.
                </p>
            </div>

            {{-- Error Alert (tampil jika ada error login) --}}
            @if($errors->any() || session('error'))
                <div class="bg-error-container border border-error/20 rounded-DEFAULT p-4 mb-6 flex items-start gap-3">
                    <span class="material-symbols-outlined text-error shrink-0">error</span>
                    <p class="font-body-sm text-body-sm text-on-error-container mt-0.5">
                        @if(session('error'))
                            {{ session('error') }}
                        @else
                            Username atau kata sandi tidak valid. Silakan periksa kembali dan coba lagi.
                        @endif
                    </p>
                </div>
            @endif

            {{-- Login Form --}}
            <form class="space-y-5" method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Userame Field --}}
                <div class="space-y-1.5">
                    <label class="font-label-md text-label-md text-on-surface block" for="username">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline text-lg">mail</span>
                        </div>
                        <input class="block w-full pl-10 pr-3 py-2.5 border {{ $errors->has('username') ? 'border-error' : 'border-outline-variant' }} bg-surface-bright rounded-DEFAULT font-body-sm text-body-sm text-on-surface placeholder:text-outline-variant focus:ring-1 focus:ring-primary focus:border-primary transition-shadow"
                               id="username"
                               name="username"
                               placeholder="nama@perusahaan.com"
                               type="username"
                               value="{{ old('username') }}"
                               autocomplete="username"
                               required/>
                    </div>
                    @error('username')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div class="space-y-1.5">
                    <label class="font-label-md text-label-md text-on-surface block" for="password">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-outline text-lg">lock</span>
                        </div>
                        <input class="block w-full pl-10 pr-10 py-2.5 border {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }} bg-surface-bright rounded-DEFAULT font-body-sm text-body-sm text-on-surface placeholder:text-outline-variant focus:ring-1 focus:ring-primary focus:border-primary transition-shadow"
                               id="password"
                               name="password"
                               placeholder="••••••••"
                               type="password"
                               autocomplete="current-password"
                               required/>
                        <button class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-on-surface transition-colors"
                                type="button"
                                onclick="togglePassword()">
                            <span class="material-symbols-outlined text-lg" id="password-toggle-icon">visibility_off</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="font-body-sm text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center">
                        <input class="h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary bg-surface-bright"
                               id="remember-me"
                               name="remember"
                               type="checkbox"/>
                        <label class="ml-2 block font-body-sm text-body-sm text-on-surface-variant cursor-pointer" for="remember-me">
                            Ingat Saya
                        </label>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="pt-4">
                    <button class="w-full flex justify-center items-center gap-2 py-2.5 px-4 border border-transparent rounded-DEFAULT shadow-sm font-label-md text-label-md text-on-primary bg-primary hover:bg-on-primary-fixed-variant focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors"
                            type="submit">
                        <span class="material-symbols-outlined text-lg">login</span>
                        <span>Masuk</span>
                    </button>
                </div>
            </form>

            {{-- Footer --}}
            <div class="mt-8 text-center">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Belum punya akun?
                    <a class="font-label-md text-label-md text-primary hover:text-on-primary-fixed-variant transition-colors hover:underline" href="#">
                        Hubungi Admin
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('password-toggle-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
            }
        }
    </script>
</body>
</html>
