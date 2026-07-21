@extends('layouts.admin')

@section('title','Tambah User')

@section('content')

<div class="bg-white rounded-3xl shadow p-8 max-w-3xl">

    <h2 class="text-2xl font-bold text-[#3E2B20] mb-6">Tambah User Baru</h2>

    <form action="{{ route('admin.user.store') }}" method="POST">
        @csrf

        <div class="space-y-5">

            <div>
                <label class="block font-semibold mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="Nama lengkap" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="email@contoh.com" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="Minimal 6 karakter" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Role</label>
                <select name="role"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">
                    <option value="user">User / Donatur</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

        </div>

        <div class="flex gap-4 mt-8">
            <button type="submit" class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-8 py-3 rounded-xl">Simpan</button>
            <a href="{{ route('admin.user.index') }}" class="border border-[#3E2B20] text-[#3E2B20] px-8 py-3 rounded-xl hover:bg-gray-50">Batal</a>
        </div>

    </form>

</div>

@endsection
