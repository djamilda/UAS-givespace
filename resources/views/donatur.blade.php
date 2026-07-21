@extends('layouts.app')

@section('title','Donatur')

@section('content')

<div class="space-y-8">

    <!-- Header -->
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-bold text-[#3E2B20]">
                Data Donatur
            </h2>

            <p class="text-gray-500 mt-1">
                Kelola seluruh data donatur GiveSpace.
            </p>
        </div>

        <button class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">
            + Tambah Donatur
        </button>

    </div>

    <!-- Statistik -->

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Total Donatur
            </p>

            <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">
                1.480
            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Donatur Baru
            </p>

            <h1 class="text-4xl font-bold text-green-600 mt-2">
                25
            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Donatur Aktif
            </p>

            <h1 class="text-4xl font-bold text-blue-600 mt-2">
                950
            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Total Donasi
            </p>

            <h1 class="text-2xl font-bold text-orange-500 mt-2">
                Rp16.760.000
            </h1>

        </div>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-3xl shadow p-5 flex justify-between">

        <input
            type="text"
            placeholder="Cari nama donatur..."
            class="border rounded-xl px-4 py-3 w-96 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">

        <select class="border rounded-xl px-4 py-3">

            <option>Semua Badge</option>
            <option>Gold</option>
            <option>Silver</option>
            <option>Bronze</option>

        </select>

    </div>

    <!-- Tabel -->

    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-[#F5EFE9]">

                <tr>

                    <th class="text-left p-5">Donatur</th>
                    <th>Email</th>
                    <th>Total Donasi</th>
                    <th>Transaksi</th>
                    <th>Badge</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5 flex items-center gap-4">

                        <img src="https://i.pravatar.cc/50?img=1"
                            class="w-12 h-12 rounded-full">

                        Ahmad Fauzi

                    </td>

                    <td>
                        ahmad@email.com
                    </td>

                    <td>
                        Rp5.000.000
                    </td>

                    <td>
                        18
                    </td>

                    <td>

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">

                            Gold

                        </span>

                    </td>

                    <td>

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5 flex items-center gap-4">

                        <img src="https://i.pravatar.cc/50?img=5"
                            class="w-12 h-12 rounded-full">

                        Siti Rahma

                    </td>

                    <td>
                        siti@email.com
                    </td>

                    <td>
                        Rp2.500.000
                    </td>

                    <td>
                        10
                    </td>

                    <td>

                        <span class="bg-gray-200 text-gray-700 px-4 py-2 rounded-full text-sm">

                            Silver

                        </span>

                    </td>

                    <td>

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5 flex items-center gap-4">

                        <img src="https://i.pravatar.cc/50?img=10"
                            class="w-12 h-12 rounded-full">

                        Budi Santoso

                    </td>

                    <td>
                        budi@email.com
                    </td>

                    <td>
                        Rp1.200.000
                    </td>

                    <td>
                        5
                    </td>

                    <td>

                        <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm">

                            Bronze

                        </span>

                    </td>

                    <td>

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

                <tr class="hover:bg-gray-50">

                    <td class="p-5 flex items-center gap-4">

                        <img src="https://i.pravatar.cc/50?img=15"
                            class="w-12 h-12 rounded-full">

                        Dinda Putri

                    </td>

                    <td>
                        dinda@email.com
                    </td>

                    <td>
                        Rp800.000
                    </td>

                    <td>
                        3
                    </td>

                    <td>

                        <span class="bg-orange-100 text-orange-700 px-4 py-2 rounded-full text-sm">

                            Bronze

                        </span>

                    </td>

                    <td>

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection