@extends('layouts.admin')

@section('title','Detail Transaksi')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.donasi.index') }}"
       class="text-[#3E2B20] hover:underline">← Kembali ke Daftar Donasi</a>
</div>

<div class="grid grid-cols-3 gap-8">

    <!-- Detail Transaksi -->
    <div class="col-span-2 bg-white rounded-3xl shadow p-8">

        <h2 class="text-2xl font-semibold text-[#3E2B20] mb-6">
            Detail Transaksi #{{ $donasi->id }}
        </h2>

        <div class="grid grid-cols-2 gap-6">

            <div>
                <p class="text-gray-500 mb-1">Donatur</p>
                <div class="flex items-center gap-3">
                    <img src="https://i.pravatar.cc/45?u={{ $donasi->user->email ?? 'default' }}" class="rounded-full">
                    <div>
                        <h3 class="font-semibold">{{ $donasi->user->name ?? '-' }}</h3>
                        <p class="text-sm text-gray-500">{{ $donasi->user->email ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Campaign</p>
                <h3 class="font-semibold text-lg">{{ $donasi->campaign->judul ?? '-' }}</h3>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Nominal</p>
                <h3 class="text-3xl font-bold text-[#3E2B20]">
                    Rp{{ number_format($donasi->nominal, 0, ',', '.') }}
                </h3>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Tanggal</p>
                <h3 class="font-semibold">{{ $donasi->created_at->format('d F Y, H:i') }}</h3>
            </div>

            <div>
                <p class="text-gray-500 mb-1">Status</p>
                @if($donasi->status == 'berhasil')
                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold">Berhasil</span>
                @elseif($donasi->status == 'pending')
                    <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full font-semibold">Pending</span>
                @else
                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-semibold">Gagal</span>
                @endif
            </div>

            <div>
                <p class="text-gray-500 mb-1">Terakhir Diupdate</p>
                <h3 class="font-semibold">{{ $donasi->updated_at->format('d F Y, H:i') }}</h3>
            </div>

        </div>

    </div>

    <!-- Update Status -->
    <div class="space-y-6">

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-5">Update Status</h3>

            <form action="{{ route('admin.donasi.update', $donasi) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block mb-2 font-medium">Status Transaksi</label>
                    <select name="status"
                            class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">
                        <option value="pending" {{ $donasi->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="berhasil" {{ $donasi->status == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
                        <option value="gagal" {{ $donasi->status == 'gagal' ? 'selected' : '' }}>Gagal</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full bg-[#3E2B20] hover:bg-[#5A4032] text-white px-6 py-3 rounded-xl transition">
                    Update Status
                </button>

            </form>

        </div>

        <div class="bg-white rounded-3xl shadow p-8">

            <h3 class="text-xl font-semibold mb-5">Aksi</h3>

            <div class="space-y-3">

                <a href="{{ route('admin.donasi.index') }}"
                   class="block text-center border border-[#3E2B20] text-[#3E2B20] px-6 py-3 rounded-xl hover:bg-[#F5EFE9] transition">
                    Kembali ke Daftar
                </a>

                <form action="{{ route('admin.donasi.destroy', $donasi) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus transaksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl transition">
                        Hapus Transaksi
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>

@endsection
