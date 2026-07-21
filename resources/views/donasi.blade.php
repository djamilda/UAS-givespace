@extends('layouts.app')

@section('title','Donasi')

@section('content')

<div class="space-y-8">

    <!-- Header -->
    <div class="flex justify-between items-center">

        <div>

            <h2 class="text-2xl font-bold text-[#3E2B20]">
                Data Donasi
            </h2>

            <p class="text-gray-500 mt-1">
                Seluruh transaksi donasi yang masuk ke GiveSpace.
            </p>

        </div>

        <button
            class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

            Export Data

        </button>

    </div>

    <!-- Statistik -->

    <div class="grid grid-cols-4 gap-6">

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">

                Total Donasi

            </p>

            <h1 class="text-3xl font-bold text-[#3E2B20] mt-2">

                Rp16.760.000

            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">

                Transaksi Hari Ini

            </p>

            <h1 class="text-3xl font-bold text-green-600 mt-2">

                25

            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">

                Donatur Aktif

            </p>

            <h1 class="text-3xl font-bold text-blue-600 mt-2">

                312

            </h1>

        </div>

        <div class="bg-white rounded-3xl shadow p-6">

            <p class="text-gray-500">

                Pending

            </p>

            <h1 class="text-3xl font-bold text-yellow-500 mt-2">

                7

            </h1>

        </div>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-3xl shadow p-5 flex justify-between">

        <input
            type="text"
            placeholder="Cari nama donatur..."
            class="border rounded-xl px-4 py-3 w-96 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">

        <select
            class="border rounded-xl px-4 py-3">

            <option>Semua Status</option>
            <option>Berhasil</option>
            <option>Pending</option>
            <option>Gagal</option>

        </select>

    </div>

    <!-- Table -->

    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-[#F5EFE9]">

                <tr>

                    <th class="text-left p-5">Donatur</th>
                    <th>Campaign</th>
                    <th>Nominal</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5">

                        Ahmad Fauzi

                    </td>

                    <td>

                        Renovasi Panti

                    </td>

                    <td>

                        Rp250.000

                    </td>

                    <td>

                        20 Juli 2026

                    </td>

                    <td>

                        <span
                            class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">

                            Berhasil

                        </span>

                    </td>

                    <td>

                        <button
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5">

                        Siti Rahma

                    </td>

                    <td>

                        Pendidikan Anak

                    </td>

                    <td>

                        Rp100.000

                    </td>

                    <td>

                        20 Juli 2026

                    </td>

                    <td>

                        <span
                            class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">

                            Pending

                        </span>

                    </td>

                    <td>

                        <button
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5">

                        Budi Santoso

                    </td>

                    <td>

                        Korban Banjir

                    </td>

                    <td>

                        Rp500.000

                    </td>

                    <td>

                        19 Juli 2026

                    </td>

                    <td>

                        <span
                            class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm">

                            Gagal

                        </span>

                    </td>

                    <td>

                        <button
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-5">

                        Dinda Putri

                    </td>

                    <td>

                        Renovasi Panti

                    </td>

                    <td>

                        Rp1.000.000

                    </td>

                    <td>

                        18 Juli 2026

                    </td>

                    <td>

                        <span
                            class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">

                            Berhasil

                        </span>

                    </td>

                    <td>

                        <button
                            class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection