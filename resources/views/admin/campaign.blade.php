@extends('layouts.admin')

@section('title','Kelola Campaign')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total Campaign</p>
        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">12</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Campaign Aktif</p>
        <h1 class="text-4xl font-bold text-green-600 mt-2">8</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Selesai</p>
        <h1 class="text-4xl font-bold text-blue-600 mt-2">3</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Draft</p>
        <h1 class="text-4xl font-bold text-orange-500 mt-2">1</h1>
    </div>

</div>

<!-- Toolbar -->

<div class="bg-white rounded-3xl shadow p-6 mb-8">

    <div class="flex justify-between items-center">

        <div class="flex gap-4">

            <input
                type="text"
                placeholder="Cari Campaign..."
                class="border rounded-xl px-4 py-3 w-80">

            <select class="border rounded-xl px-4 py-3">

                <option>Semua Status</option>
                <option>Aktif</option>
                <option>Selesai</option>
                <option>Draft</option>

            </select>

        </div>

        <button
            class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-6 py-3 rounded-xl">

            + Tambah Campaign

        </button>

    </div>

</div>

<!-- Table -->

<div class="bg-white rounded-3xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-[#F5EFE9]">

<tr>

<th class="text-left p-5">Campaign</th>

<th>Target</th>

<th>Terkumpul</th>

<th>Progress</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<tr class="border-b hover:bg-gray-50">

<td class="p-5">

<div>

<h3 class="font-semibold">

Renovasi Panti Asuhan

</h3>

<p class="text-gray-500 text-sm">

20 Juli 2026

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

<div class="bg-[#3E2B20] h-3 rounded-full" style="width:74%"></div>

</div>

<p class="text-xs mt-2">74%</p>

</td>

<td>

<span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">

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

Hapus

</button>

</div>

</td>

</tr>

<tr class="border-b hover:bg-gray-50">

<td class="p-5">

<div>

<h3 class="font-semibold">

Pendidikan Anak

</h3>

<p class="text-gray-500 text-sm">

18 Juli 2026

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

<div class="bg-green-600 h-3 rounded-full" style="width:86%"></div>

</div>

<p class="text-xs mt-2">86%</p>

</td>

<td>

<span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">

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

Hapus

</button>

</div>

</td>

</tr>

<tr class="hover:bg-gray-50">

<td class="p-5">

<div>

<h3 class="font-semibold">

Korban Banjir

</h3>

<p class="text-gray-500 text-sm">

15 Juli 2026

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

<div class="bg-blue-600 h-3 rounded-full w-full"></div>

</div>

<p class="text-xs mt-2">100%</p>

</td>

<td>

<span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full">

Selesai

</span>

</td>

<td>

<div class="flex gap-2">

<button class="bg-blue-500 text-white px-3 py-2 rounded-lg">

Detail

</button>

<button class="bg-gray-500 text-white px-3 py-2 rounded-lg">

Arsip

</button>

</div>

</td>

</tr>

</tbody>

</table>

</div>

<!-- Pagination -->

<div class="flex justify-end mt-6">

<nav class="flex gap-2">

<button class="px-4 py-2 rounded-lg border">

<

</button>

<button class="px-4 py-2 rounded-lg bg-[#3E2B20] text-white">

1

</button>

<button class="px-4 py-2 rounded-lg border">

2

</button>

<button class="px-4 py-2 rounded-lg border">

3

</button>

<button class="px-4 py-2 rounded-lg border">

>

</button>

</nav>

</div>

@endsection