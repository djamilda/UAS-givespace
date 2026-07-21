@extends('layouts.app')

@section('title','Pengaturan')

@section('content')

<div class="space-y-8">

    <!-- Header -->
    <div>

        <h2 class="text-2xl font-bold text-[#3E2B20]">

            Pengaturan Akun

        </h2>

        <p class="text-gray-500 mt-2">

            Kelola informasi akun administrator dan pengaturan aplikasi GiveSpace.

        </p>

    </div>

    <div class="grid grid-cols-3 gap-8">

        <!-- Profil -->

        <div class="bg-white rounded-3xl shadow p-8">

            <div class="flex flex-col items-center">

                <img src="https://i.pravatar.cc/150?img=12"
                    class="w-32 h-32 rounded-full">

                <h2 class="text-2xl font-bold mt-5">

                    Admin GiveSpace

                </h2>

                <p class="text-gray-500">

                    admin@givespace.com

                </p>

                <button
                    class="mt-6 bg-[#3E2B20] text-white px-6 py-3 rounded-xl hover:bg-[#5A4032]">

                    Ubah Foto

                </button>

            </div>

        </div>

        <!-- Form -->

        <div class="col-span-2 space-y-6">

            <!-- Informasi Akun -->

            <div class="bg-white rounded-3xl shadow p-8">

                <h3 class="text-xl font-semibold text-[#3E2B20] mb-6">

                    Informasi Akun

                </h3>

                <div class="grid grid-cols-2 gap-5">

                    <div>

                        <label class="block mb-2 font-medium">

                            Nama Lengkap

                        </label>

                        <input
                            type="text"
                            value="Admin GiveSpace"
                            class="w-full border rounded-xl p-3">

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">

                            Email

                        </label>

                        <input
                            type="email"
                            value="admin@givespace.com"
                            class="w-full border rounded-xl p-3">

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">

                            Nomor Telepon

                        </label>

                        <input
                            type="text"
                            value="081234567890"
                            class="w-full border rounded-xl p-3">

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">

                            Jabatan

                        </label>

                        <input
                            type="text"
                            value="Administrator"
                            class="w-full border rounded-xl p-3">

                    </div>

                </div>

            </div>

            <!-- Password -->

            <div class="bg-white rounded-3xl shadow p-8">

                <h3 class="text-xl font-semibold text-[#3E2B20] mb-6">

                    Ganti Password

                </h3>

                <div class="space-y-5">

                    <input
                        type="password"
                        placeholder="Password Lama"
                        class="w-full border rounded-xl p-3">

                    <input
                        type="password"
                        placeholder="Password Baru"
                        class="w-full border rounded-xl p-3">

                    <input
                        type="password"
                        placeholder="Konfirmasi Password Baru"
                        class="w-full border rounded-xl p-3">

                </div>

            </div>

            <!-- Notifikasi -->

            <div class="bg-white rounded-3xl shadow p-8">

                <h3 class="text-xl font-semibold text-[#3E2B20] mb-6">

                    Pengaturan Notifikasi

                </h3>

                <div class="space-y-4">

                    <label class="flex items-center justify-between">

                        <span>Email Notifikasi</span>

                        <input type="checkbox" checked class="w-5 h-5">

                    </label>

                    <label class="flex items-center justify-between">

                        <span>Notifikasi Donasi Baru</span>

                        <input type="checkbox" checked class="w-5 h-5">

                    </label>

                    <label class="flex items-center justify-between">

                        <span>Newsletter</span>

                        <input type="checkbox" class="w-5 h-5">

                    </label>

                </div>

            </div>

            <!-- Tema -->

            <div class="bg-white rounded-3xl shadow p-8">

                <h3 class="text-xl font-semibold text-[#3E2B20] mb-6">

                    Tema Aplikasi

                </h3>

                <select class="w-full border rounded-xl p-3">

                    <option>Brown Classic</option>
                    <option>Dark Mode</option>
                    <option>Light Mode</option>

                </select>

            </div>

            <!-- Tombol -->

            <div class="flex justify-end gap-4">

                <button
                    class="px-6 py-3 rounded-xl border border-gray-300">

                    Batal

                </button>

                <button
                    class="px-8 py-3 rounded-xl bg-[#3E2B20] text-white hover:bg-[#5A4032]">

                    Simpan Perubahan

                </button>

            </div>

        </div>

    </div>

</div>

@endsection