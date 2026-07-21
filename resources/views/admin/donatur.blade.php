@extends('layouts.admin')

@section('title','Kelola Donatur')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Donatur</p>
        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">1.480</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Donatur Aktif</p>
        <h1 class="text-4xl font-bold text-green-600 mt-2">1.320</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Donatur Baru</p>
        <h1 class="text-4xl font-bold text-blue-600 mt-2">58</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Donatur VIP</p>
        <h1 class="text-4xl font-bold text-yellow-500 mt-2">45</h1>
    </div>

</div>

<!-- Toolbar -->

<div class="bg-white rounded-3xl shadow p-6 mb-8">

    <div class="flex justify-between items-center">

        <div class="flex gap-4">

            <input
                type="text"
                placeholder="Cari Donatur..."
                class="border rounded-xl px-4 py-3 w-80">

            <select class="border rounded-xl px-4 py-3">

                <option>Semua Badge</option>
                <option>Gold</option>
                <option>Silver</option>
                <option>Bronze</option>

            </select>

        </div>

        <button
            class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

            Export Data

        </button>

    </div>

</div>

<!-- Table -->

<div class="bg-white rounded-3xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-[#F5EFE9]">

<tr>

<th class="text-left p-5">Donatur</th>

<th>Email</th>

<th>Total Donasi</th>

<th>Transaksi</th>

<th>Badge</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<tr class="border-b hover:bg-gray-50">

<td class="p-5">

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=12"
class="rounded-full">

<div>

<h3 class="font-semibold">

Ahmad Fauzi

</h3>

<p class="text-sm text-gray-500">

08123456789

</p>

</div>

</div>

</td>

<td>

ahmad@gmail.com

</td>

<td>

Rp5.200.000

</td>

<td>

18

</td>

<td>

<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

🥇 Gold

</span>

</td>

<td>

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Aktif

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-yellow-500 text-white px-3 py-2 rounded-lg">

Edit

</button>

<button class="bg-red-500 text-white px-3 py-2 rounded-lg">

Nonaktifkan

</button>

</div>

</td>

</tr>

<tr class="border-b hover:bg-gray-50">

<td class="p-5">

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=25"
class="rounded-full">

<div>

<h3 class="font-semibold">

Siti Rahma

</h3>

<p class="text-sm text-gray-500">

08139876543

</p>

</div>

</div>

</td>

<td>

siti@gmail.com

</td>

<td>

Rp2.450.000

</td>

<td>

10

</td>

<td>

<span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full">

🥈 Silver

</span>

</td>

<td>

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Aktif

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-yellow-500 text-white px-3 py-2 rounded-lg">

Edit

</button>

<button class="bg-red-500 text-white px-3 py-2 rounded-lg">

Nonaktifkan

</button>

</div>

</td>

</tr>

<tr class="hover:bg-gray-50">

<td class="p-5">

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=18"
class="rounded-full">

<div>

<h3 class="font-semibold">

Budi Santoso

</h3>

<p class="text-sm text-gray-500">

082233445566

</p>

</div>

</div>

</td>

<td>

budi@gmail.com

</td>

<td>

Rp900.000

</td>

<td>

4

</td>

<td>

<span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full">

🥉 Bronze

</span>

</td>

<td>

<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

Tidak Aktif

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-yellow-500 text-white px-3 py-2 rounded-lg">

Edit

</button>

<button class="bg-green-500 text-white px-3 py-2 rounded-lg">

Aktifkan

</button>

</div>

</td>

</tr>

</tbody>

</table>

</div>

<!-- Ringkasan -->

<div class="grid grid-cols-3 gap-6 mt-8">

<div class="bg-white rounded-3xl shadow p-6">

<h3 class="font-semibold text-lg mb-4">

Top Donatur

</h3>

<ol class="space-y-3">

<li>🥇 Ahmad Fauzi - Rp5.200.000</li>

<li>🥈 Siti Rahma - Rp2.450.000</li>

<li>🥉 Dinda Putri - Rp1.850.000</li>

</ol>

</div>

<div class="bg-white rounded-3xl shadow p-6">

<h3 class="font-semibold text-lg mb-4">

Statistik Badge

</h3>

<p>🥇 Gold : 45</p>

<p>🥈 Silver : 120</p>

<p>🥉 Bronze : 1.315</p>

</div>

<div class="bg-white rounded-3xl shadow p-6">

<h3 class="font-semibold text-lg mb-4">

Donatur Baru Minggu Ini

</h3>

<p class="text-5xl font-bold text-[#3E2B20]">

58

</p>

</div>

</div>

@endsection