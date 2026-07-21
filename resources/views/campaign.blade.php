@extends('layouts.app')

@section('title','Galang Dana')

@section('content')

<div class="space-y-8">

    <!-- Header -->
    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-2xl font-bold text-[#3E2B20]">
                Daftar Campaign
            </h2>

            <p class="text-gray-500 mt-1">
                Kelola seluruh program galang dana yang sedang berlangsung.
            </p>
        </div>

        <button
            class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032] transition">

            + Tambah Campaign

        </button>

    </div>

    <!-- Statistik -->

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Total Campaign
            </p>

            <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">
                12
            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Campaign Aktif
            </p>

            <h1 class="text-4xl font-bold text-green-600 mt-2">
                8
            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Selesai
            </p>

            <h1 class="text-4xl font-bold text-blue-600 mt-2">
                4
            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">
                Dana Terkumpul
            </p>

            <h1 class="text-2xl font-bold text-orange-500 mt-2">

                Rp16.760.000

            </h1>

        </div>

    </div>

    <!-- Tabel -->

    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-[#F4EEE8]">

                <tr class="text-left">

                    <th class="p-5">Campaign</th>

                    <th>Target</th>

                    <th>Terkumpul</th>

                    <th>Progress</th>

                    <th>Status</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <!-- ROW -->

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5">

                        <div>

                            <h3 class="font-semibold">

                                Renovasi Panti Asuhan

                            </h3>

                            <p class="text-sm text-gray-500">

                                Dibuat 12 Juli 2026

                            </p>

                        </div>

                    </td>

                    <td>

                        Rp25.000.000

                    </td>

                    <td>

                        Rp18.500.000

                    </td>

                    <td class="w-64">

                        <div class="bg-gray-200 rounded-full h-3">

                            <div
                                class="bg-[#3E2B20] h-3 rounded-full"
                                style="width:74%">

                            </div>

                        </div>

                        <p class="text-xs mt-2">

                            74%

                        </p>

                    </td>

                    <td>

                        <span
                            class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">

                            Aktif

                        </span>

                    </td>

                    <td>

                        <div class="flex gap-2">

                            <button
                                class="bg-blue-500 text-white px-3 py-2 rounded-lg">

                                Detail

                            </button>

                            <button
                                class="bg-yellow-500 text-white px-3 py-2 rounded-lg">

                                Edit

                            </button>

                            <button
                                class="bg-red-500 text-white px-3 py-2 rounded-lg">

                                Hapus

                            </button>

                        </div>

                    </td>

                </tr>

                <!-- ROW -->

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5">

                        <div>

                            <h3 class="font-semibold">

                                Bantuan Pendidikan

                            </h3>

                            <p class="text-sm text-gray-500">

                                Dibuat 10 Juli 2026

                            </p>

                        </div>

                    </td>

                    <td>

                        Rp15.000.000

                    </td>

                    <td>

                        Rp13.000.000

                    </td>

                    <td class="w-64">

                        <div class="bg-gray-200 rounded-full h-3">

                            <div
                                class="bg-[#3E2B20] h-3 rounded-full"
                                style="width:86%">

                            </div>

                        </div>

                        <p class="text-xs mt-2">

                            86%

                        </p>

                    </td>

                    <td>

                        <span
                            class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">

                            Aktif

                        </span>

                    </td>

                    <td>

                        <div class="flex gap-2">

                            <button
                                class="bg-blue-500 text-white px-3 py-2 rounded-lg">

                                Detail

                            </button>

                            <button
                                class="bg-yellow-500 text-white px-3 py-2 rounded-lg">

                                Edit

                            </button>

                            <button
                                class="bg-red-500 text-white px-3 py-2 rounded-lg">

                                Hapus

                            </button>

                        </div>

                    </td>

                </tr>

                <!-- ROW -->

                <tr class="hover:bg-gray-50">

                    <td class="p-5">

                        <div>

                            <h3 class="font-semibold">

                                Bantuan Korban Banjir

                            </h3>

                            <p class="text-sm text-gray-500">

                                Dibuat 5 Juli 2026

                            </p>

                        </div>

                    </td>

                    <td>

                        Rp30.000.000

                    </td>

                    <td>

                        Rp30.000.000

                    </td>

                    <td class="w-64">

                        <div class="bg-gray-200 rounded-full h-3">

                            <div
                                class="bg-green-600 h-3 rounded-full"
                                style="width:100%">

                            </div>

                        </div>

                        <p class="text-xs mt-2">

                            100%

                        </p>

                    </td>

                    <td>

                        <span
                            class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm">

                            Selesai

                        </span>

                    </td>

                    <td>

                        <div class="flex gap-2">

                            <button
                                class="bg-blue-500 text-white px-3 py-2 rounded-lg">

                                Detail

                            </button>

                            <button
                                class="bg-gray-500 text-white px-3 py-2 rounded-lg">

                                Arsip

                            </button>

                        </div>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection