@extends('layouts.admin')

@section('title','Kelola Cerita')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Cerita</p>
        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">35</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Dipublikasikan</p>
        <h1 class="text-4xl font-bold text-green-600 mt-2">28</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Draft</p>
        <h1 class="text-4xl font-bold text-yellow-500 mt-2">5</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Arsip</p>
        <h1 class="text-4xl font-bold text-blue-600 mt-2">2</h1>
    </div>

</div>

<!-- Toolbar -->

<div class="bg-white rounded-3xl shadow p-6 mb-8">

    <div class="flex justify-between items-center">

        <div class="flex gap-4">

            <input
                type="text"
                placeholder="Cari cerita..."
                class="border rounded-xl px-4 py-3 w-80 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">

            <select class="border rounded-xl px-4 py-3">

                <option>Semua Status</option>
                <option>Dipublikasikan</option>
                <option>Draft</option>
                <option>Arsip</option>

            </select>

        </div>

        <button
            class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-6 py-3 rounded-xl">

            + Tambah Cerita

        </button>

    </div>

</div>

<!-- Card Cerita -->

<div class="grid grid-cols-3 gap-6">

    <!-- Card -->

    <div class="bg-white rounded-3xl shadow overflow-hidden hover:shadow-xl transition">

        <img
            src="https://picsum.photos/600/350?1"
            class="w-full h-52 object-cover">

        <div class="p-6">

            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                Dipublikasikan

            </span>

            <h2 class="text-xl font-semibold mt-4">

                Renovasi Panti Asuhan Dimulai

            </h2>

            <p class="text-gray-500 mt-3 text-sm">

                Proses renovasi telah memasuki tahap pembangunan ruang belajar dan ruang tidur.

            </p>

            <div class="flex justify-between mt-6 text-sm text-gray-400">

                <span>20 Juli 2026</span>

                <span>👁️ 352</span>

            </div>

            <div class="flex gap-2 mt-6">

                <button
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl">

                    Detail

                </button>

                <button
                    class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-xl">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-2 rounded-xl">

                    Hapus

                </button>

            </div>

        </div>

    </div>

    <!-- Card -->

    <div class="bg-white rounded-3xl shadow overflow-hidden hover:shadow-xl transition">

        <img
            src="https://picsum.photos/600/350?2"
            class="w-full h-52 object-cover">

        <div class="p-6">

            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                Draft

            </span>

            <h2 class="text-xl font-semibold mt-4">

                Bantuan Pendidikan Anak

            </h2>

            <p class="text-gray-500 mt-3 text-sm">

                Artikel mengenai penyaluran perlengkapan sekolah kepada anak-anak.

            </p>

            <div class="flex justify-between mt-6 text-sm text-gray-400">

                <span>18 Juli 2026</span>

                <span>👁️ 140</span>

            </div>

            <div class="flex gap-2 mt-6">

                <button
                    class="flex-1 bg-blue-500 text-white py-2 rounded-xl">

                    Detail

                </button>

                <button
                    class="flex-1 bg-yellow-500 text-white py-2 rounded-xl">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 text-white py-2 rounded-xl">

                    Hapus

                </button>

            </div>

        </div>

    </div>

    <!-- Card -->

    <div class="bg-white rounded-3xl shadow overflow-hidden hover:shadow-xl transition">

        <img
            src="https://picsum.photos/600/350?3"
            class="w-full h-52 object-cover">

        <div class="p-6">

            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                Arsip

            </span>

            <h2 class="text-xl font-semibold mt-4">

                Bantuan Korban Banjir

            </h2>

            <p class="text-gray-500 mt-3 text-sm">

                Seluruh bantuan sembako telah berhasil disalurkan kepada masyarakat.

            </p>

            <div class="flex justify-between mt-6 text-sm text-gray-400">

                <span>15 Juli 2026</span>

                <span>👁️ 510</span>

            </div>

            <div class="flex gap-2 mt-6">

                <button
                    class="flex-1 bg-blue-500 text-white py-2 rounded-xl">

                    Detail

                </button>

                <button
                    class="flex-1 bg-yellow-500 text-white py-2 rounded-xl">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 text-white py-2 rounded-xl">

                    Hapus

                </button>

            </div>

        </div>

    </div>

</div>

<!-- Riwayat -->

<div class="bg-white rounded-3xl shadow mt-8 p-6">

    <div class="flex justify-between items-center mb-5">

        <h2 class="text-xl font-semibold">

            Riwayat Publikasi

        </h2>

        <button
            class="border border-[#3E2B20] text-[#3E2B20] px-5 py-2 rounded-xl">

            Lihat Semua

        </button>

    </div>

    <table class="w-full">

        <thead class="border-b">

            <tr>

                <th class="text-left py-4">Judul</th>
                <th>Penulis</th>
                <th>Tanggal</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <tr class="border-b hover:bg-gray-50">

                <td class="py-4">

                    Renovasi Panti Asuhan

                </td>

                <td>Admin</td>

                <td>20 Juli 2026</td>

                <td>

                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                        Publish

                    </span>

                </td>

            </tr>

            <tr class="border-b hover:bg-gray-50">

                <td class="py-4">

                    Bantuan Pendidikan

                </td>

                <td>Admin</td>

                <td>18 Juli 2026</td>

                <td>

                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                        Draft

                    </span>

                </td>

            </tr>

            <tr class="hover:bg-gray-50">

                <td class="py-4">

                    Korban Banjir

                </td>

                <td>Admin</td>

                <td>15 Juli 2026</td>

                <td>

                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

                        Arsip

                    </span>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection