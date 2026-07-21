@extends('layouts.app')

@section('title','Cerita')

@section('content')

<div class="space-y-8">

    <!-- Header -->
    <div class="flex justify-between items-center">

        <div>

            <h2 class="text-2xl font-bold text-[#3E2B20]">

                Cerita Campaign

            </h2>

            <p class="text-gray-500 mt-1">

                Kelola cerita, kabar terbaru, dan perkembangan dari setiap campaign.

            </p>

        </div>

        <button class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

            + Tambah Cerita

        </button>

    </div>


    <!-- Card -->

    <div class="grid grid-cols-3 gap-6">

        <!-- Card 1 -->

        <div class="bg-white rounded-3xl shadow overflow-hidden">

            <img src="https://picsum.photos/500/300?1"
                class="w-full h-52 object-cover">

            <div class="p-6">

                <span
                    class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                    Dipublikasikan

                </span>

                <h3 class="text-xl font-semibold mt-4">

                    Renovasi Panti Asuhan Dimulai

                </h3>

                <p class="text-gray-500 mt-3">

                    Renovasi ruang belajar telah dimulai dan proses pembangunan berjalan sesuai rencana.

                </p>

                <div class="flex justify-between items-center mt-6">

                    <span class="text-sm text-gray-400">

                        20 Juli 2026

                    </span>

                    <div class="space-x-2">

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                        <button class="bg-yellow-500 text-white px-4 py-2 rounded-lg">

                            Edit

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- Card 2 -->

        <div class="bg-white rounded-3xl shadow overflow-hidden">

            <img src="https://picsum.photos/500/300?2"
                class="w-full h-52 object-cover">

            <div class="p-6">

                <span
                    class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                    Draft

                </span>

                <h3 class="text-xl font-semibold mt-4">

                    Bantuan Pendidikan

                </h3>

                <p class="text-gray-500 mt-3">

                    Cerita mengenai penyaluran perlengkapan sekolah kepada anak-anak.

                </p>

                <div class="flex justify-between items-center mt-6">

                    <span class="text-sm text-gray-400">

                        18 Juli 2026

                    </span>

                    <div class="space-x-2">

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                        <button class="bg-yellow-500 text-white px-4 py-2 rounded-lg">

                            Edit

                        </button>

                    </div>

                </div>

            </div>

        </div>


        <!-- Card 3 -->

        <div class="bg-white rounded-3xl shadow overflow-hidden">

            <img src="https://picsum.photos/500/300?3"
                class="w-full h-52 object-cover">

            <div class="p-6">

                <span
                    class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                    Selesai

                </span>

                <h3 class="text-xl font-semibold mt-4">

                    Korban Banjir Telah Menerima Bantuan

                </h3>

                <p class="text-gray-500 mt-3">

                    Seluruh paket sembako dan kebutuhan pokok telah berhasil disalurkan.

                </p>

                <div class="flex justify-between items-center mt-6">

                    <span class="text-sm text-gray-400">

                        15 Juli 2026

                    </span>

                    <div class="space-x-2">

                        <button class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                            Detail

                        </button>

                        <button class="bg-red-500 text-white px-4 py-2 rounded-lg">

                            Hapus

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Riwayat -->

    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-xl font-semibold mb-5">

            Riwayat Aktivitas

        </h2>

        <table class="w-full">

            <thead>

                <tr class="border-b">

                    <th class="text-left py-4">Judul</th>

                    <th class="text-left">Penulis</th>

                    <th class="text-left">Tanggal</th>

                    <th class="text-left">Status</th>

                </tr>

            </thead>

            <tbody>

                <tr class="border-b">

                    <td class="py-4">

                        Renovasi Panti Asuhan

                    </td>

                    <td>

                        Admin

                    </td>

                    <td>

                        20 Juli 2026

                    </td>

                    <td>

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                            Publish

                        </span>

                    </td>

                </tr>

                <tr class="border-b">

                    <td class="py-4">

                        Bantuan Pendidikan

                    </td>

                    <td>

                        Admin

                    </td>

                    <td>

                        18 Juli 2026

                    </td>

                    <td>

                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                            Draft

                        </span>

                    </td>

                </tr>

                <tr>

                    <td class="py-4">

                        Korban Banjir

                    </td>

                    <td>

                        Admin

                    </td>

                    <td>

                        15 Juli 2026

                    </td>

                    <td>

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

                            Selesai

                        </span>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection