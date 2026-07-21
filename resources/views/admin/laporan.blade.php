@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Donasi</p>
        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">
            Rp16.760.000
        </h1>
        <p class="text-green-600 mt-2">↑ 12% dari bulan lalu</p>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Campaign</p>
        <h1 class="text-4xl font-bold text-blue-600 mt-2">
            12
        </h1>
        <p class="text-gray-500 mt-2">8 Campaign Aktif</p>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Donatur</p>
        <h1 class="text-4xl font-bold text-orange-500 mt-2">
            1.480
        </h1>
        <p class="text-gray-500 mt-2">58 Donatur Baru</p>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Rata-rata Donasi</p>
        <h1 class="text-4xl font-bold text-purple-600 mt-2">
            Rp320.000
        </h1>
        <p class="text-gray-500 mt-2">Per Transaksi</p>
    </div>

</div>

<!-- Filter -->
<div class="bg-white rounded-3xl shadow p-6 mb-8">

    <div class="flex justify-between items-center flex-wrap gap-4">

        <div class="flex gap-4">

            <input type="date"
                   class="border rounded-xl px-4 py-3">

            <input type="date"
                   class="border rounded-xl px-4 py-3">

        </div>

        <div class="flex gap-3">

            <button class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">
                Filter
            </button>

            <button class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700">
                Export Excel
            </button>

            <button class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700">
                Export PDF
            </button>

        </div>

    </div>

</div>

<!-- Grafik -->
<div class="grid grid-cols-3 gap-6 mb-8">

    <div class="col-span-2 bg-white rounded-3xl shadow p-6">

        <h2 class="text-xl font-semibold mb-6 text-[#3E2B20]">

            Grafik Donasi Bulanan

        </h2>

        <canvas id="donationChart" height="120"></canvas>

    </div>

    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-xl font-semibold mb-6">

            Persentase Campaign

        </h2>

        <canvas id="campaignChart"></canvas>

    </div>

</div>

<!-- Tabel Laporan -->

<div class="bg-white rounded-3xl shadow overflow-hidden">

    <div class="px-6 py-5 border-b">

        <h2 class="text-xl font-semibold">

            Laporan Donasi

        </h2>

    </div>

    <table class="w-full">

        <thead class="bg-[#F5EFE9]">

            <tr>

                <th class="text-left p-5">Tanggal</th>

                <th>Campaign</th>

                <th>Donatur</th>

                <th>Nominal</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            <tr class="border-b hover:bg-gray-50">

                <td class="p-5">20 Juli 2026</td>

                <td>Renovasi Panti</td>

                <td>Ahmad Fauzi</td>

                <td>Rp500.000</td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Berhasil
                    </span>
                </td>

            </tr>

            <tr class="border-b hover:bg-gray-50">

                <td class="p-5">19 Juli 2026</td>

                <td>Pendidikan Anak</td>

                <td>Siti Rahma</td>

                <td>Rp300.000</td>

                <td>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Berhasil
                    </span>
                </td>

            </tr>

            <tr>

                <td class="p-5">18 Juli 2026</td>

                <td>Bantuan Banjir</td>

                <td>Budi Santoso</td>

                <td>Rp1.000.000</td>

                <td>
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                        Pending
                    </span>
                </td>

            </tr>

        </tbody>

    </table>

</div>

<!-- Ringkasan -->
<div class="grid grid-cols-3 gap-6 mt-8">

    <div class="bg-white rounded-3xl shadow p-6">

        <h3 class="font-semibold text-lg mb-4">
            Campaign Terbaik
        </h3>

        <p>🥇 Renovasi Panti</p>
        <p>Rp18.500.000</p>

    </div>

    <div class="bg-white rounded-3xl shadow p-6">

        <h3 class="font-semibold text-lg mb-4">
            Donatur Terbesar
        </h3>

        <p>🥇 Ahmad Fauzi</p>
        <p>Rp5.200.000</p>

    </div>

    <div class="bg-white rounded-3xl shadow p-6">

        <h3 class="font-semibold text-lg mb-4">
            Total Transaksi
        </h3>

        <h1 class="text-5xl font-bold text-[#3E2B20]">
            523
        </h1>

    </div>

</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const donationCtx = document.getElementById('donationChart');

new Chart(donationCtx,{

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

responsive:true,

plugins:{

legend:{display:false}

}

}

});

const campaignCtx=document.getElementById('campaignChart');

new Chart(campaignCtx,{

type:'doughnut',

data:{

labels:['Aktif','Selesai','Draft'],

datasets:[{

data:[8,3,1],

backgroundColor:[

'#5A4032',

'#16A34A',

'#FACC15'

]

}]

}

});

</script>

@endsection