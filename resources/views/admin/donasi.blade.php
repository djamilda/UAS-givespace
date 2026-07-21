@extends('layouts.admin')

@section('title','Kelola Donasi')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Donasi</p>
        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">
            Rp16.760.000
        </h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Transaksi</p>
        <h1 class="text-4xl font-bold text-blue-600 mt-2">
            523
        </h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Berhasil</p>
        <h1 class="text-4xl font-bold text-green-600 mt-2">
            497
        </h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Pending</p>
        <h1 class="text-4xl font-bold text-yellow-500 mt-2">
            26
        </h1>
    </div>

</div>

<!-- Toolbar -->

<div class="bg-white rounded-3xl shadow p-6 mb-8">

    <div class="flex justify-between items-center">

        <div class="flex gap-4">

            <input
                type="text"
                placeholder="Cari Donatur..."
                class="border rounded-xl px-4 py-3 w-80 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">

            <select class="border rounded-xl px-4 py-3">

                <option>Semua Status</option>
                <option>Berhasil</option>
                <option>Pending</option>
                <option>Gagal</option>

            </select>

        </div>

        <button
            class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

            Export Excel

        </button>

    </div>

</div>

<!-- Tabel -->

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

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=1"
class="rounded-full">

Ahmad Fauzi

</div>

</td>

<td>Renovasi Panti</td>

<td>Rp500.000</td>

<td>20 Juli 2026</td>

<td>

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Berhasil

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-red-500 text-white px-3 py-2 rounded-lg">

Hapus

</button>

</div>

</td>

</tr>

<tr class="border-b hover:bg-gray-50">

<td class="p-5">

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=5"
class="rounded-full">

Siti Rahma

</div>

</td>

<td>Pendidikan Anak</td>

<td>Rp250.000</td>

<td>19 Juli 2026</td>

<td>

<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

Pending

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-red-500 text-white px-3 py-2 rounded-lg">

Hapus

</button>

</div>

</td>

</tr>

<tr class="hover:bg-gray-50">

<td class="p-5">

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=10"
class="rounded-full">

Budi Santoso

</div>

</td>

<td>Bantuan Banjir</td>

<td>Rp1.000.000</td>

<td>18 Juli 2026</td>

<td>

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Berhasil

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-red-500 text-white px-3 py-2 rounded-lg">

Hapus

</button>

</div>

</td>

</tr>

</tbody>

</table>

</div>

<!-- Pagination -->

<div class="flex justify-end mt-6">

<button class="px-4 py-2 border rounded-lg mr-2">

<

</button>

<button class="px-4 py-2 bg-[#3E2B20] text-white rounded-lg mr-2">

1

</button>

<button class="px-4 py-2 border rounded-lg mr-2">

2

</button>

<button class="px-4 py-2 border rounded-lg">

>

</button>

</div>

@endsection