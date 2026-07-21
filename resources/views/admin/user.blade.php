@extends('layouts.admin')

@section('title','Kelola User')

@section('content')

<!-- Statistik -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Total User</p>
        <h1 class="text-4xl font-bold text-[#3E2B20] mt-2">1.625</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Admin</p>
        <h1 class="text-4xl font-bold text-red-600 mt-2">5</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">Donatur</p>
        <h1 class="text-4xl font-bold text-green-600 mt-2">1.480</h1>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <p class="text-gray-500">User Baru</p>
        <h1 class="text-4xl font-bold text-blue-600 mt-2">65</h1>
    </div>

</div>

<!-- Toolbar -->

<div class="bg-white rounded-3xl shadow p-6 mb-8">

    <div class="flex justify-between items-center">

        <div class="flex gap-4">

            <input
                type="text"
                placeholder="Cari User..."
                class="border rounded-xl px-4 py-3 w-80">

            <select class="border rounded-xl px-4 py-3">

                <option>Semua Role</option>
                <option>Admin</option>
                <option>Donatur</option>

            </select>

        </div>

        <button
            class="bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

            + Tambah User

        </button>

    </div>

</div>

<!-- Table -->

<div class="bg-white rounded-3xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-[#F5EFE9]">

<tr>

<th class="text-left p-5">User</th>

<th>Email</th>

<th>Role</th>

<th>Status</th>

<th>Bergabung</th>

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

Admin GiveSpace

</h3>

<p class="text-sm text-gray-500">

08123456789

</p>

</div>

</div>

</td>

<td>

admin@givespace.com

</td>

<td>

<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

Admin

</span>

</td>

<td>

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Aktif

</span>

</td>

<td>

01 Januari 2026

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

<div class="flex items-center gap-3">

<img src="https://i.pravatar.cc/45?img=25"
class="rounded-full">

<div>

<h3 class="font-semibold">

Ahmad Fauzi

</h3>

<p class="text-sm text-gray-500">

0813456789

</p>

</div>

</div>

</td>

<td>

ahmad@gmail.com

</td>

<td>

<span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

Donatur

</span>

</td>

<td>

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Aktif

</span>

</td>

<td>

15 Februari 2026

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

</tbody>

</table>

</div>

<!-- Ringkasan -->

<div class="grid grid-cols-3 gap-6 mt-8">

<div class="bg-white rounded-3xl shadow p-6">

<h3 class="font-semibold text-lg mb-3">

Role User

</h3>

<p>👑 Admin : 5</p>

<p>💝 Donatur : 1480</p>

<p>👤 User : 140</p>

</div>

<div class="bg-white rounded-3xl shadow p-6">

<h3 class="font-semibold text-lg mb-3">

Status User

</h3>

<p class="text-green-600">Aktif : 1600</p>

<p class="text-red-600">Nonaktif : 25</p>

</div>

<div class="bg-white rounded-3xl shadow p-6">

<h3 class="font-semibold text-lg mb-3">

Registrasi Hari Ini</h3>

<h1 class="text-5xl font-bold text-[#3E2B20]">

12

</h1>

</div>

</div>

@endsection