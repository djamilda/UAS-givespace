<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - GiveSpace</title>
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

        <!-- Left panel: story / impact -->
        <div class="hidden lg:flex lg:w-[46%] relative bg-coffee-800 text-cream flex-col justify-between overflow-hidden">
            <div class="absolute inset-0 dot-pattern text-coffee-700/40"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-clay/20 blur-3xl"></div>
            <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full bg-sage/10 blur-3xl"></div>

            <div class="relative z-10 px-12 pt-12">
                <a href="/" class="inline-flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-clay flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.3 4.5 6 4.5c2.2 0 3.7 1.2 6 3.5 2.3-2.3 3.8-3.5 6-3.5 3.7 0 5.5 3.7 4 7.2C19.5 16.4 12 21 12 21z" fill="currentColor" class="text-cream"/></svg>
                    </span>
                    <span class="font-display text-lg tracking-wide">GiveSpace</span>
                </a>
            </div>

            <div class="relative z-10 px-12 fade-up">
                <p class="text-sm uppercase tracking-[0.2em] text-coffee-200 mb-4">Bergabung Bersama Kami</p>
                <h1 class="font-display text-4xl leading-[1.15] mb-6">
                    Satu langkah kecilmu<br/>adalah awal dari<br/>perubahan.
                </h1>
                <p class="text-coffee-100/80 text-[15px] leading-relaxed max-w-sm mb-8">
                    Buat akun GiveSpace untuk mulai menyalurkan kebaikan dan memantau dampak donasi secara transparan.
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

        <!-- Right panel: register form -->
        <div class="flex-1 flex items-center justify-center px-6 py-12 sm:px-10">
            <div class="w-full max-w-sm fade-up">

                <!-- Mobile logo -->
                <div class="lg:hidden flex items-center gap-2.5 mb-10">
                    <span class="w-8 h-8 rounded-full bg-clay flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.3 4.5 6 4.5c2.2 0 3.7 1.2 6 3.5 2.3-2.3 3.8-3.5 6-3.5 3.7 0 5.5 3.7 4 7.2C19.5 16.4 12 21 12 21z" fill="currentColor" class="text-clay"/></svg>
                    </span>
                    <span class="font-display text-lg text-coffee-800 tracking-wide">GiveSpace</span>
                </div>

                <h2 class="font-display text-3xl text-coffee-900 mb-2">Buat akun baru</h2>
                <p class="text-coffee-600 text-sm mb-8">Isi data diri kamu untuk mulai berbagi.</p>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3">
                        <p class="text-sm text-red-700 font-medium">Periksa lagi data yang kamu masukkan.</p>
                        <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-coffee-800 mb-1.5">Nama Lengkap</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Contoh: Budi Santoso"
                            class="w-full rounded-xl border border-coffee-200 bg-white px-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-coffee-800 mb-1.5">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@email.com"
                            class="w-full rounded-xl border border-coffee-200 bg-white px-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-coffee-800 mb-1.5">Kata sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-coffee-200 bg-white px-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-coffee-800 mb-1.5">Konfirmasi Kata sandi</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Masukkan ulang kata sandi"
                            class="w-full rounded-xl border border-coffee-200 bg-white px-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-coffee-800 hover:bg-coffee-900 text-cream font-semibold text-sm py-3.5 transition mt-2
                               focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-clay"
                    >
                        Daftar Sekarang
                    </button>
                </form>

                <p class="text-center text-xs text-coffee-600 mt-6">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-semibold text-coffee-900 underline hover:text-clay">
                        Masuk di sini
                    </a>
                </p>

            </div>
        </div>
    </div>

</body>
</html>