@extends('layouts.admin')

@section('title','Edit Status Donasi')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.donasi.index') }}"
       class="text-[#3E2B20] hover:underline">← Kembali ke Daftar Donasi</a>
</div>

<div class="max-w-2xl">

    <div class="bg-white rounded-3xl shadow p-8">

        <h2 class="text-2xl font-semibold text-[#3E2B20] mb-6">
            Edit Status Transaksi #{{ $donasi->id }}
        </h2>

        <!-- Info -->
        <div class="bg-[#F5EFE9] rounded-xl p-5 mb-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">Donatur</p>
                    <p class="font-semibold">{{ $donasi->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Campaign</p>
                    <p class="font-semibold">{{ $donasi->campaign->judul ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Nominal</p>
                    <p class="font-semibold text-[#3E2B20]">Rp{{ number_format($donasi->nominal, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Tanggal</p>
                    <p class="font-semibold">{{ $donasi->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.donasi.update', $donasi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block mb-2 font-medium">Status Transaksi</label>
                <select name="status"
                        class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">
                    <option value="pending" {{ $donasi->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="berhasil" {{ $donasi->status == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
                    <option value="gagal" {{ $donasi->status == 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>

            <div class="flex gap-4">
                <button type="submit"
                        class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-8 py-3 rounded-xl transition">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.donasi.index') }}"
                   class="border border-gray-300 px-8 py-3 rounded-xl hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
