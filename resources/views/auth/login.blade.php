<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - GiveSpace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F7F2EA',
                        coffee: {
                            50: '#F7F2EA',
                            100: '#EDE1D0',
                            200: '#D8C3A5',
                            400: '#A9805A',
                            600: '#7A5636',
                            700: '#5C4028',
                            800: '#42301F',
                            900: '#2D2116',
                        },
                        clay: '#AD6A45',
                        sage: '#7C8862',
                    },
                    fontFamily: {
                        display: ['Fraunces', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Fraunces', serif; font-optical-sizing: auto; }
        .dot-pattern {
            background-image: radial-gradient(currentColor 1.5px, transparent 1.5px);
            background-size: 22px 22px;
        }
        .growth-arc {
            stroke-dasharray: 251;
            stroke-dashoffset: 68;
        }
        @media (prefers-reduced-motion: no-preference) {
            .fade-up { animation: fadeUp 0.6s ease-out both; }
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        }
    </style>
</head>
<body class="bg-coffee-50">

    <div class="min-h-screen flex">

        <!-- Panel Kiri: Brand & Impact -->
        <div class="hidden lg:flex lg:w-[46%] relative bg-coffee-800 text-cream flex-col justify-between overflow-hidden">
            <div class="absolute inset-0 dot-pattern text-coffee-700/40"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-clay/20 blur-3xl"></div>
            <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-sage/10 blur-3xl"></div>

            <div class="relative z-10 px-12 pt-12">
                <a href="/" class="inline-flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-clay flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.3 4.5 6 4.5c2.2 0 3.7 1.2 6 3.5 2.3-2.3 3.8-3.5 6-3.5 3.7 0 5.5 3.7 4 7.2C19.5 16.4 12 21 12 21z" fill="currentColor" class="text-cream"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg tracking-wide">GiveSpace</span>
                </a>
            </div>

            <div class="relative z-10 px-12 fade-up">
                <p class="text-sm uppercase tracking-[0.2em] text-coffee-200 mb-4">Selamat Datang Kembali</p>
                <h1 class="font-display text-4xl leading-[1.15] mb-6">
                    Setiap ruang kecil<br/>dapat memberikan<br/>dampak besar.
                </h1>
                <p class="text-coffee-100/80 text-[15px] leading-relaxed max-w-sm mb-8">
                    Masuk ke akun Anda untuk melanjutkan perjalanan kebaikan dan memantau penyaluran bantuan secara nyata.
                </p>

                <div class="flex items-center gap-4 border-t border-coffee-600/60 pt-6">
                    <svg width="56" height="56" viewBox="0 0 56 56" class="shrink-0">
                        <circle cx="28" cy="28" r="24" fill="none" stroke="#5C4028" stroke-width="4"/>
                        <circle cx="28" cy="28" r="24" fill="none" stroke="#AD6A45" stroke-width="4"
                            stroke-linecap="round" transform="rotate(-90 28 28)"
                            class="growth-arc" pathLength="251" style="stroke-dasharray:251;stroke-dashoffset:65;"/>
                        <text x="28" y="33" text-anchor="middle" fill="#F7F2EA" font-size="13" font-family="Inter" font-weight="600">100%</text>
                    </svg>
                    <div>
                        <p class="text-sm text-cream font-medium">Aman & Terverifikasi</p>
                        <p class="text-xs text-coffee-200/70">Setiap donasi disalurkan secara transparan</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 px-12 pb-10 pt-10">
                <p class="text-xs text-coffee-200/60">&copy; {{ date('Y') }} GiveSpace. Ruang untuk kebaikan bersama.</p>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="flex-1 flex items-center justify-center px-6 py-12 sm:px-10">
            <div class="w-full max-w-sm fade-up">

                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center gap-2.5 mb-10">
                    <span class="w-8 h-8 rounded-full bg-clay flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.3 4.5 6 4.5c2.2 0 3.7 1.2 6 3.5 2.3-2.3 3.8-3.5 6-3.5 3.7 0 5.5 3.7 4 7.2C19.5 16.4 12 21 12 21z" fill="currentColor" class="text-clay"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg text-coffee-800 tracking-wide">GiveSpace</span>
                </div>

                <h2 class="font-display text-3xl text-coffee-900 mb-2">Masuk akun</h2>
                <p class="text-coffee-600 text-sm mb-8">Masukkan email dan kata sandi Anda untuk melanjutkan.</p>

                <!-- Status Pesan (misal: setelah reset password) -->
                @if (session('status'))
                    <div class="mb-6 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3">
                        <p class="text-sm text-red-700 font-medium">Gagal masuk. Periksa kembali data Anda.</p>
                        <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-coffee-800 mb-1.5">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-coffee-200 bg-white px-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-medium text-coffee-800">Kata sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs text-coffee-600 hover:text-clay font-medium transition">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-coffee-200 bg-white px-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                        >
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-coffee-200 text-clay focus:ring-clay/40"
                            >
                            <span class="text-xs text-coffee-700">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-coffee-800 hover:bg-coffee-900 text-cream font-semibold text-sm py-3.5 transition mt-2
                               focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-clay"
                    >
                        Masuk
                    </button>
                </form>

                <!-- Link ke Halaman Registrasi -->
                <p class="text-center text-xs text-coffee-600 mt-6">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-semibold text-coffee-900 underline hover:text-clay">
                        Daftar di sini
                    </a>
                </p>

                <!-- Link ke Login Admin -->
                <div class="mt-4 pt-4 border-t border-coffee-200/50">
                    <a href="{{ route('admin.login') }}" class="flex items-center justify-center gap-2 text-xs text-coffee-600 hover:text-clay transition group">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-coffee-400 group-hover:text-clay transition">
                            <path d="M12 2L4 6V12C4 17.5 7.5 22.3 12 24C16.5 22.3 20 17.5 20 12V6L12 2Z" 
                                  stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="font-semibold">Masuk sebagai Admin</span>
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>