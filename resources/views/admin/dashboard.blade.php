@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Donasi</p>

        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">
            Rp16.760.000
        </h1>

        <p class="text-green-600 mt-2">
            ↑ 12% dari bulan lalu
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Campaign Aktif</p>

        <h1 class="text-4xl font-bold text-blue-600 mt-2">
            12
        </h1>

        <p class="text-gray-500 mt-2">
            3 Campaign Baru
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Donatur</p>

        <h1 class="text-4xl font-bold text-orange-500 mt-2">
            1.480
        </h1>

        <p class="text-gray-500 mt-2">
            25 Hari Ini
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Cerita Dipublikasikan</p>

        <h1 class="text-4xl font-bold text-purple-600 mt-2">
            35
        </h1>

        <p class="text-gray-500 mt-2">
            5 Draft
        </p>
    </div>

</div>

<!-- Grafik dan Progress -->
<div class="grid grid-cols-3 gap-6 mb-8">

    <!-- Grafik -->

    <div class="col-span-2 bg-white rounded-3xl shadow p-6">

        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl font-semibold text-[#3E2B20]">
                Grafik Donasi Bulanan
            </h2>

            <select class="border rounded-lg px-3 py-2">

                <option>2026</option>
                <option>2025</option>

            </select>

        </div>

        <canvas id="donationChart" height="120"></canvas>

    </div>

    <!-- Progress Campaign -->

    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-xl font-semibold mb-6">
            Progress Campaign
        </h2>

        <div class="space-y-6">

            <div>

                <div class="flex justify-between mb-2">

                    <span>Renovasi Panti</span>

                    <span>74%</span>

                </div>

                <div class="bg-gray-200 rounded-full h-3">

                    <div class="bg-[#3E2B20] h-3 rounded-full w-3/4"></div>

                </div>

            </div>

            <div>

                <div class="flex justify-between mb-2">

                    <span>Pendidikan Anak</span>

                    <span>86%</span>

                </div>

                <div class="bg-gray-200 rounded-full h-3">

                    <div class="bg-green-600 h-3 rounded-full" style="width:86%"></div>

                </div>

            </div>

            <div>

                <div class="flex justify-between mb-2">

                    <span>Korban Banjir</span>

                    <span>100%</span>

                </div>

                <div class="bg-gray-200 rounded-full h-3">

                    <div class="bg-blue-600 h-3 rounded-full w-full"></div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Tabel -->
<div class="grid grid-cols-2 gap-6">

    <!-- Donasi Terbaru -->

    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-xl font-semibold mb-5">

            Donasi Terbaru

        </h2>

        <table class="w-full">

            <thead>

                <tr class="border-b">

                    <th class="text-left py-3">Donatur</th>
                    <th>Nominal</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                <tr class="border-b">

                    <td class="py-4">Ahmad Fauzi</td>

                    <td>Rp500.000</td>

                    <td>

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                            Berhasil

                        </span>

                    </td>

                </tr>

                <tr class="border-b">

                    <td class="py-4">Siti Rahma</td>

                    <td>Rp300.000</td>

                    <td>

                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                            Pending

                        </span>

                    </td>

                </tr>

                <tr>

                    <td class="py-4">Budi</td>

                    <td>Rp1.000.000</td>

                    <td>

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                            Berhasil

                        </span>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

    <!-- Aktivitas -->

    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-xl font-semibold mb-5">

            Aktivitas Terbaru

        </h2>

        <div class="space-y-5">

            <div class="flex gap-3">

                <span>🟢</span>

                <div>

                    <h3 class="font-semibold">

                        Donasi Baru

                    </h3>

                    <p class="text-gray-500 text-sm">

                        Ahmad berdonasi Rp500.000

                    </p>

                </div>

            </div>

            <div class="flex gap-3">

                <span>📢</span>

                <div>

                    <h3 class="font-semibold">

                        Campaign Ditambahkan

                    </h3>

                    <p class="text-gray-500 text-sm">

                        Program Pendidikan Anak

                    </p>

                </div>

            </div>

            <div class="flex gap-3">

                <span>📖</span>

                <div>

                    <h3 class="font-semibold">

                        Cerita Dipublikasikan

                    </h3>

                    <p class="text-gray-500 text-sm">

                        Renovasi Panti Asuhan

                    </p>

                </div>

            </div>

            <div class="flex gap-3">

                <span>👤</span>

                <div>

                    <h3 class="font-semibold">

                        User Baru

                    </h3>

                    <p class="text-gray-500 text-sm">

                        Dinda Putri berhasil mendaftar

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('donationChart');

new Chart(ctx, {

    type:'bar',

    data:{

        labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul'],

        datasets:[{

            label:'Donasi',

            data:[3,5,7,6,8,10,12],

            backgroundColor:'#5A4032',

            borderRadius:10

        }]

    },

    options:{

        plugins:{

            legend:{
                display:false
            }

        },

        responsive:true

    }

});

</script>

@endsection