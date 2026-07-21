<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiveSpace</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:Poppins,sans-serif;
            background:#F6F2EC;
        }
    </style>
</head>

<body>

<div class="flex min-h-screen">

    <!-- SIDEBAR -->

    <aside class="w-64 bg-[#3E2B20] text-white flex flex-col">

        <div class="px-8 py-8">

            <h1 class="text-3xl font-bold">
                🤍 GiveSpace
            </h1>

        </div>

        <nav class="flex-1 px-5 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#5A4032] transition {{ request()->routeIs('dashboard') ? 'bg-[#5A4032]' : '' }}">

                📊 Ringkasan

            </a>

            <a href="{{ route('campaign') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#5A4032] transition {{ request()->routeIs('campaign') ? 'bg-[#5A4032]' : '' }}">

                📢 Galang Dana

            </a>

            <a href="{{ route('cerita') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#5A4032] transition {{ request()->routeIs('cerita') ? 'bg-[#5A4032]' : '' }}">

                📖 Cerita

            </a>

            <a href="{{ route('donasi') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#5A4032] transition {{ request()->routeIs('donasi') ? 'bg-[#5A4032]' : '' }}">

                💳 Donasi

            </a>

            <a href="{{ route('donatur') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#5A4032] transition {{ request()->routeIs('donatur') ? 'bg-[#5A4032]' : '' }}">

                👥 Donatur

            </a>

            <a href="{{ route('pengaturan') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#5A4032] transition {{ request()->routeIs('pengaturan') ? 'bg-[#5A4032]' : '' }}">

                ⚙️ Pengaturan

            </a>

        </nav>

        <div class="p-6 text-xs text-gray-300">

            © 2026 GiveSpace

            <br>

            Ruang untuk kebaikan bersama.

        </div>

    </aside>



    <!-- CONTENT -->

    <main class="flex-1 p-10">

        <div class="flex justify-between items-center mb-8">

            <div>

                <p class="uppercase tracking-widest text-sm text-gray-500">
                    Kabar Baik Hari Ini
                </p>

                <h1 class="text-5xl font-serif text-[#3E2B20]">
                    @yield('title')
                </h1>

            </div>

            <div class="bg-white rounded-full px-6 py-3 shadow">

                <p class="font-semibold">

                    Akun Admin

                </p>

                <p class="text-sm text-gray-500">

                    admin@givespace.com

                </p>

            </div>

        </div>

        @yield('content')

    </main>

</div>

</body>
</html>