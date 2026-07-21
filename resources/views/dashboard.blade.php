@extends('layouts.app')

@section('title','Ringkasan Dashboard')

@section('content')

<div class="grid grid-cols-4 gap-6">

    <div class="space-y-5">

        <div class="bg-white rounded-3xl p-6 shadow">

            <h3 class="text-gray-500">
                Total Donasi
            </h3>

            <h2 class="text-4xl font-bold mt-2 text-[#3E2B20]">

                Rp16.760.000

            </h2>

            <p class="text-orange-500 mt-2">

                ↑12% dari bulan lalu

            </p>

        </div>

        <div class="bg-white rounded-3xl p-6 shadow">

            <h3 class="text-gray-500">

                Galang Dana Aktif

            </h3>

            <h2 class="text-4xl font-bold mt-2 text-[#3E2B20]">

                12

            </h2>

            <p class="text-orange-500">

                2 program hampir selesai

            </p>

        </div>

        <div class="bg-white rounded-3xl p-6 shadow">

            <h3 class="text-gray-500">

                Donatur Baru

            </h3>

            <h2 class="text-4xl font-bold mt-2 text-[#3E2B20]">

                1.480

            </h2>

            <p class="text-orange-500">

                Orang sudah berbagi

            </p>

        </div>

    </div>



    <div class="col-span-2 bg-white rounded-3xl shadow p-8">

        <h2 class="font-semibold text-2xl mb-8">

            Trend Donasi Mingguan

        </h2>

        <div class="flex justify-between items-end h-80">

            <div class="w-10 h-24 rounded bg-gray-200"></div>
            <div class="w-10 h-40 rounded bg-gray-200"></div>
            <div class="w-10 h-20 rounded bg-gray-200"></div>
            <div class="w-10 h-52 rounded bg-[#3E2B20]"></div>
            <div class="w-10 h-28 rounded bg-gray-200"></div>
            <div class="w-10 h-44 rounded bg-gray-200"></div>
            <div class="w-10 h-52 rounded bg-gray-200"></div>

        </div>

    </div>



    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="font-semibold text-2xl mb-6">

            Cerita Terbaru

        </h2>

        <div class="space-y-6">

            <div>

                <h3 class="font-semibold">

                    Kesehatan untuk Semua

                </h3>

                <p class="text-sm text-gray-500">

                    Bantuan medis telah disalurkan.

                </p>

            </div>

            <div>

                <h3 class="font-semibold">

                    Pendidikan Anak Desa

                </h3>

                <p class="text-sm text-gray-500">

                    200 paket alat tulis telah diterima.

                </p>

            </div>

            <div>

                <h3 class="font-semibold">

                    Renovasi Panti Asuhan

                </h3>

                <p class="text-sm text-gray-500">

                    Renovasi memasuki tahap akhir.

                </p>

            </div>

        </div>

    </div>

</div>

@endsection