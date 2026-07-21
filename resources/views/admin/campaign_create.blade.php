@extends('layouts.admin')

@section('title','Tambah Campaign')

@section('content')

<div class="bg-white rounded-3xl shadow p-8 max-w-3xl">

    <h2 class="text-2xl font-bold text-[#3E2B20] mb-6">Tambah Campaign Baru</h2>

    <form action="{{ route('admin.campaign.store') }}" method="POST">
        @csrf

        <div class="space-y-5">

            <div>
                <label class="block font-semibold mb-2">Judul Campaign</label>
                <input type="text" name="judul" value="{{ old('judul') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="Masukkan judul campaign" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="Deskripsi campaign">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-2">Target Donasi (Rp)</label>
                <input type="number" name="target_donasi" value="{{ old('target_donasi') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="Contoh: 25000000" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">URL Gambar</label>
                <input type="url" name="image" value="{{ old('image') }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    placeholder="https://contoh.com/gambar.jpg">
            </div>

            <div>
                <label class="block font-semibold mb-2">Status</label>
                <select name="status"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">
                    <option value="draft">Draft</option>
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

        </div>

        <div class="flex gap-4 mt-8">
            <button type="submit"
                class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-8 py-3 rounded-xl">
                Simpan
            </button>
            <a href="{{ route('admin.campaign.index') }}"
                class="border border-[#3E2B20] text-[#3E2B20] px-8 py-3 rounded-xl hover:bg-gray-50">
                Batal
            </a>
        </div>

    </form>

</div>

@endsection
