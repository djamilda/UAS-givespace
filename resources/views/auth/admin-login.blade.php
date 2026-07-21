<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GiveSpace</title>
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
        .admin-glow {
            box-shadow: 0 0 60px rgba(173, 106, 69, 0.15), 0 0 120px rgba(124, 136, 98, 0.08);
        }
        .shield-pulse {
            animation: shieldPulse 3s ease-in-out infinite;
        }
        @keyframes shieldPulse {
            0%, 100% { filter: drop-shadow(0 0 8px rgba(173, 106, 69, 0.3)); }
            50% { filter: drop-shadow(0 0 16px rgba(173, 106, 69, 0.6)); }
        }
        @media (prefers-reduced-motion: no-preference) {
            .fade-up { animation: fadeUp 0.6s ease-out both; }
            .fade-up-delay { animation: fadeUp 0.6s ease-out 0.15s both; }
            .fade-up-delay-2 { animation: fadeUp 0.6s ease-out 0.3s both; }
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(12px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .float {
                animation: floatAnim 6s ease-in-out infinite;
            }
            @keyframes floatAnim {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-8px); }
            }
        }
        .grid-pattern {
            background-image: 
                linear-gradient(rgba(92, 64, 40, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(92, 64, 40, 0.06) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        input:focus {
            box-shadow: 0 0 0 3px rgba(173, 106, 69, 0.15);
        }
    </style>
</head>
<body class="bg-coffee-900 min-h-screen">

    <div class="min-h-screen flex">

        <!-- Panel Kiri: Admin Branding -->
        <div class="hidden lg:flex lg:w-[46%] relative bg-gradient-to-br from-coffee-900 via-coffee-800 to-coffee-900 text-cream flex-col justify-between overflow-hidden">
            <div class="absolute inset-0 dot-pattern text-coffee-700/20"></div>
            <div class="absolute -bottom-32 -left-32 w-[500px] h-[500px] rounded-full bg-clay/10 blur-[100px]"></div>
            <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-sage/8 blur-[80px]"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-clay/5 blur-[60px]"></div>

            <div class="relative z-10 px-12 pt-12">
                <a href="/" class="inline-flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-full bg-clay flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.3 4.5 6 4.5c2.2 0 3.7 1.2 6 3.5 2.3-2.3 3.8-3.5 6-3.5 3.7 0 5.5 3.7 4 7.2C19.5 16.4 12 21 12 21z" fill="currentColor" class="text-cream"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg tracking-wide">GiveSpace</span>
                    <span class="ml-2 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.15em] bg-clay/20 text-clay rounded-full border border-clay/30">Admin</span>
                </a>
            </div>

            <div class="relative z-10 px-12 fade-up flex flex-col items-center text-center">
                <!-- Shield Icon -->
                <div class="shield-pulse float mb-8">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <path d="M40 8L14 20V38C14 54.6 25.2 70 40 74C54.8 70 66 54.6 66 38V20L40 8Z" 
                              fill="none" stroke="#AD6A45" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="M40 12L18 22.5V38C18 52.8 28 67 40 70.5C52 67 62 52.8 62 38V22.5L40 12Z" 
                              fill="#AD6A45" fill-opacity="0.1"/>
                        <path d="M34 40L38 44L48 34" stroke="#AD6A45" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <p class="text-sm uppercase tracking-[0.2em] text-coffee-200 mb-4">Panel Administrasi</p>
                <h1 class="font-display text-4xl leading-[1.15] mb-6">
                    Kelola dengan<br/>penuh tanggung<br/>jawab.
                </h1>
                <p class="text-coffee-100/70 text-[15px] leading-relaxed max-w-sm mb-10">
                    Akses panel admin untuk mengelola pengguna, donasi, dan memastikan setiap bantuan tersalurkan dengan baik.
                </p>

                <!-- Admin Stats -->
                <div class="grid grid-cols-3 gap-4 w-full max-w-sm fade-up-delay">
                    <div class="bg-coffee-700/30 backdrop-blur-sm rounded-xl p-4 border border-coffee-600/20">
                        <p class="font-display text-2xl text-clay">24/7</p>
                        <p class="text-[11px] text-coffee-200/60 mt-1">Monitoring</p>
                    </div>
                    <div class="bg-coffee-700/30 backdrop-blur-sm rounded-xl p-4 border border-coffee-600/20">
                        <p class="font-display text-2xl text-clay">100%</p>
                        <p class="text-[11px] text-coffee-200/60 mt-1">Terenkripsi</p>
                    </div>
                    <div class="bg-coffee-700/30 backdrop-blur-sm rounded-xl p-4 border border-coffee-600/20">
                        <p class="font-display text-2xl text-clay">SSL</p>
                        <p class="text-[11px] text-coffee-200/60 mt-1">Terlindungi</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 px-12 pb-10 pt-10 fade-up-delay-2">
                <div class="flex items-center gap-3 border-t border-coffee-600/30 pt-6">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <p class="text-xs text-coffee-200/60">Sistem berjalan normal &bull; &copy; {{ date('Y') }} GiveSpace Admin</p>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Login Admin -->
        <div class="flex-1 flex items-center justify-center px-6 py-12 sm:px-10 bg-cream relative overflow-hidden">
            <div class="absolute inset-0 grid-pattern"></div>
            <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-clay/5 blur-[80px]"></div>
            <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-sage/5 blur-[60px]"></div>
            
            <div class="w-full max-w-sm relative z-10 fade-up">

                <!-- Mobile Logo -->
                <div class="lg:hidden flex items-center gap-2.5 mb-10">
                    <span class="w-8 h-8 rounded-full bg-clay flex items-center justify-center">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.3 4.5 6 4.5c2.2 0 3.7 1.2 6 3.5 2.3-2.3 3.8-3.5 6-3.5 3.7 0 5.5 3.7 4 7.2C19.5 16.4 12 21 12 21z" fill="currentColor" class="text-clay"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg text-coffee-800 tracking-wide">GiveSpace</span>
                    <span class="ml-2 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.15em] bg-clay/10 text-clay rounded-full border border-clay/20">Admin</span>
                </div>

                <!-- Admin Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-coffee-800/5 border border-coffee-800/10 rounded-full mb-6 fade-up">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="text-clay">
                        <path d="M12 2L4 6V12C4 17.5 7.5 22.3 12 24C16.5 22.3 20 17.5 20 12V6L12 2Z" 
                              fill="currentColor" fill-opacity="0.15" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="text-[11px] font-semibold text-coffee-800 uppercase tracking-wider">Akses Terbatas</span>
                </div>

                <h2 class="font-display text-3xl text-coffee-900 mb-2 fade-up-delay">Login Admin</h2>
                <p class="text-coffee-600 text-sm mb-8 fade-up-delay">Masukkan kredensial admin untuk mengakses panel pengelolaan.</p>

                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 fade-up">
                        <div class="flex items-center gap-2 mb-1">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-red-500">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M12 8V12M12 16H12.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                            <p class="text-sm text-red-700 font-medium">Akses ditolak</p>
                        </div>
                        <ul class="mt-1 text-sm text-red-600 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Status Pesan -->
                @if (session('status'))
                    <div class="mb-6 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4 fade-up-delay-2">
                    @csrf

                    <div>
                        <label for="admin-email" class="block text-sm font-medium text-coffee-800 mb-1.5">Email Admin</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-coffee-400">
                                    <rect x="2" y="4" width="20" height="16" rx="3" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M2 7L12 13L22 7" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <input
                                id="admin-email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="admin@givespace.id"
                                class="w-full rounded-xl border border-coffee-200 bg-white pl-11 pr-4 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="admin-password" class="block text-sm font-medium text-coffee-800 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-coffee-400">
                                    <rect x="3" y="11" width="18" height="11" rx="3" stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M7 11V7C7 4.2 9.2 2 12 2C14.8 2 17 4.2 17 7V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <circle cx="12" cy="16.5" r="1.5" fill="currentColor"/>
                                </svg>
                            </div>
                            <input
                                id="admin-password"
                                type="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="w-full rounded-xl border border-coffee-200 bg-white pl-11 pr-12 py-3 text-coffee-900 placeholder-coffee-400 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-clay/40 focus:border-clay transition"
                            >
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-coffee-400 hover:text-coffee-600 transition">
                                <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                    <path d="M1 12S5 4 12 4S23 12 23 12S19 20 12 20S1 12 1 12Z" stroke="currentColor" stroke-width="1.5"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/>
                                </svg>
                                <svg id="eye-off-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" class="hidden">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20C5 20 1 12 1 12A18.45 18.45 0 0 1 5.06 7.06M9.9 4.24A9.12 9.12 0 0 1 12 4C19 4 23 12 23 12A18.5 18.5 0 0 1 19.73 16.73" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <path d="M1 1L23 23" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-coffee-200 text-clay focus:ring-clay/40"
                            >
                            <span class="text-xs text-coffee-700">Ingat sesi admin</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-coffee-800 hover:bg-coffee-900 text-cream font-semibold text-sm py-3.5 transition mt-2
                               focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-clay
                               flex items-center justify-center gap-2 group"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="group-hover:scale-110 transition-transform">
                            <path d="M12 2L4 6V12C4 17.5 7.5 22.3 12 24C16.5 22.3 20 17.5 20 12V6L12 2Z" 
                                  fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                        </svg>
                        Masuk sebagai Admin
                    </button>
                </form>

                <!-- Link kembali ke login user -->
                <div class="mt-8 pt-6 border-t border-coffee-200/60">
                    <p class="text-center text-xs text-coffee-600">
                        Bukan admin?
                        <a href="{{ route('login') }}" class="font-semibold text-coffee-900 underline hover:text-clay transition">
                            Kembali ke halaman login
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('admin-password');
            const eyeIcon = document.getElementById('eye-icon');
            const eyeOffIcon = document.getElementById('eye-off-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        }
    </script>

</body>
</html>
