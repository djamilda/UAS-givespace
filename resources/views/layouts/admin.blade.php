<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | GiveSpace Admin</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#F7F3EE;
        }

        .sidebar-scroll::-webkit-scrollbar{
            width:6px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb{
            background:#6B4E3D;
            border-radius:20px;
        }
    </style>

</head>
<body>

<div class="flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->

    <aside class="w-72 bg-[#3E2B20] text-white flex flex-col">

        <!-- Logo -->

        <div class="px-8 py-7 border-b border-[#5A4032]">

            <h1 class="text-3xl font-bold">
                🤍 GiveSpace
            </h1>

            <p class="text-sm text-gray-300 mt-1">
                Admin Panel
            </p>

        </div>

        <!-- Menu -->

        <div class="flex-1 overflow-y-auto sidebar-scroll py-5">

            <nav class="space-y-2 px-4">

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    📊 Dashboard

                </a>

                <a href="{{ route('admin.campaign') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.campaign') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    📢 Campaign

                </a>

                <a href="{{ route('admin.cerita') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.cerita') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    📖 Cerita

                </a>

                <a href="{{ route('admin.donasi') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.donasi') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    💰 Donasi

                </a>

                <a href="{{ route('admin.donatur') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.donatur') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    👥 Donatur

                </a>

                <a href="{{ route('admin.user') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.user') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    👤 User

                </a>

                <a href="{{ route('admin.laporan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.laporan') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    📈 Laporan

                </a>

                <a href="{{ route('admin.pengaturan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.pengaturan') ? 'bg-[#5A4032]' : 'hover:bg-[#5A4032]' }}">

                    ⚙️ Pengaturan

                </a>

            </nav>

        </div>

        <!-- Footer Sidebar -->

        <div class="border-t border-[#5A4032] p-5">

            <div class="flex items-center gap-3">

                <img
                    src="https://i.pravatar.cc/60?img=12"
                    class="w-12 h-12 rounded-full">

                <div>

                    <h3 class="font-semibold">

                        Admin

                    </h3>

                    <p class="text-sm text-gray-300">

                        admin@givespace.com

                    </p>

                </div>

            </div>

            <button
                class="mt-5 w-full bg-red-500 hover:bg-red-600 rounded-xl py-3">

                Logout

            </button>

        </div>

    </aside>

    <!-- ================= CONTENT ================= -->

    <main class="flex-1">

        <!-- Navbar -->

        <header class="bg-white shadow px-8 py-5 flex justify-between items-center">

            <div>

                <h1 class="text-3xl font-bold text-[#3E2B20]">

                    @yield('title')

                </h1>

                <p class="text-gray-500 mt-1">

                    Selamat datang di Dashboard Admin GiveSpace

                </p>

            </div>

            <div class="flex items-center gap-5">

                <button class="text-2xl">

                    🔔

                </button>

                <img
                    src="https://i.pravatar.cc/50?img=12"
                    class="w-12 h-12 rounded-full">

            </div>

        </header>

        <!-- Isi -->

        <div class="p-8">

            @yield('content')

        </div>

    </main>

</div>

</body>
</html>