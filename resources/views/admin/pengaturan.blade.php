@extends('layouts.admin')

@section('title','Pengaturan')

@section('content')

<!-- Judul -->
<div class="mb-8">

    <h2 class="text-3xl font-bold text-[#3E2B20]">
        Pengaturan Sistem
    </h2>

    <p class="text-gray-500 mt-2">
        Kelola informasi website, akun admin, metode pembayaran, dan tampilan aplikasi.
    </p>

</div>

<div class="grid grid-cols-3 gap-8">

    <!-- ================= LEFT ================= -->

    <div class="col-span-2 space-y-8">

        <!-- Informasi Website -->

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-6">

                Informasi Website

            </h3>

            <div class="grid grid-cols-2 gap-6">

                <div>

                    <label class="block mb-2 font-medium">

                        Nama Website

                    </label>

                    <input
                        type="text"
                        value="GiveSpace"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

                <div>

                    <label class="block mb-2 font-medium">

                        Email

                    </label>

                    <input
                        type="email"
                        value="admin@givespace.com"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

                <div>

                    <label class="block mb-2 font-medium">

                        Nomor Telepon

                    </label>

                    <input
                        type="text"
                        value="081234567890"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

                <div>

                    <label class="block mb-2 font-medium">

                        Website

                    </label>

                    <input
                        type="text"
                        value="www.givespace.com"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

            </div>

            <div class="mt-6">

                <label class="block mb-2 font-medium">

                    Alamat

                </label>

                <textarea
                    rows="4"
                    class="w-full border rounded-xl px-4 py-3">Pontianak, Kalimantan Barat</textarea>

            </div>

        </div>

        <!-- Rekening -->

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-6">

                Rekening Donasi

            </h3>

            <div class="grid grid-cols-2 gap-6">

                <div>

                    <label class="block mb-2">

                        Nama Bank

                    </label>

                    <input
                        class="w-full border rounded-xl px-4 py-3"
                        value="Bank BCA">

                </div>

                <div>

                    <label class="block mb-2">

                        Nomor Rekening

                    </label>

                    <input
                        class="w-full border rounded-xl px-4 py-3"
                        value="1234567890">

                </div>

                <div class="col-span-2">

                    <label class="block mb-2">

                        Atas Nama

                    </label>

                    <input
                        class="w-full border rounded-xl px-4 py-3"
                        value="Yayasan GiveSpace">

                </div>

            </div>

        </div>

        <!-- Password -->

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-6">

                Ubah Password

            </h3>

            <div class="space-y-5">

                <input
                    type="password"
                    placeholder="Password Lama"
                    class="w-full border rounded-xl px-4 py-3">

                <input
                    type="password"
                    placeholder="Password Baru"
                    class="w-full border rounded-xl px-4 py-3">

                <input
                    type="password"
                    placeholder="Konfirmasi Password"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

        </div>

    </div>

    <!-- ================= RIGHT ================= -->

    <div class="space-y-8">

        <!-- Logo -->

        <div class="bg-white rounded-3xl shadow p-8 text-center">

            <img
                src="https://picsum.photos/180"
                class="mx-auto rounded-full w-36 h-36 object-cover">

            <button
                class="mt-6 bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

                Upload Logo

            </button>

        </div>

        <!-- Pengaturan -->

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-5">

                Pengaturan Umum

            </h3>

            <div class="space-y-5">

                <label class="flex justify-between items-center">

                    <span>Email Notifikasi</span>

                    <input type="checkbox" checked>

                </label>

                <label class="flex justify-between items-center">

                    <span>Mode Maintenance</span>

                    <input type="checkbox">

                </label>

                <label class="flex justify-between items-center">

                    <span>Verifikasi Donasi</span>

                    <input type="checkbox" checked>

                </label>

                <label class="flex justify-between items-center">

                    <span>Auto Publish Cerita</span>

                    <input type="checkbox">

                </label>

            </div>

        </div>

        <!-- Statistik -->

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-5">

                Informasi Sistem

            </h3>

            <div class="space-y-4">

                <div class="flex justify-between">

                    <span>Versi</span>

                    <span>1.0.0</span>

                </div>

                <div class="flex justify-between">

                    <span>Laravel</span>

                    <span>13</span>

                </div>

                <div class="flex justify-between">

                    <span>PHP</span>

                    <span>8.x</span>

                </div>

                <div class="flex justify-between">

                    <span>Status</span>

                    <span class="text-green-600">

                        Online

                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Tombol -->

<div class="mt-10 flex justify-end gap-4">

    <button
        class="border border-gray-300 px-8 py-3 rounded-xl">

        Reset

    </button>

    <button
        class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-8 py-3 rounded-xl">

        Simpan Perubahan

    </button>

</div>

@endsection