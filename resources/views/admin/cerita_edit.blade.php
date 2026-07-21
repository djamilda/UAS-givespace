@extends('layouts.admin')

@section('title','Edit Cerita')

@section('content')

<div class="bg-white rounded-3xl shadow p-8 max-w-3xl">

    <h2 class="text-2xl font-bold text-[#3E2B20] mb-6">Edit Cerita</h2>

    <form action="{{ route('admin.cerita.update', $cerita) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-5">

            <div>
                <label class="block font-semibold mb-2">Judul Cerita</label>
                <input type="text" name="judul" value="{{ old('judul', $cerita->judul) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    required>{{ old('deskripsi', $cerita->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block font-semibold mb-2">URL Gambar</label>
                <input type="url" name="image" value="{{ old('image', $cerita->image) }}"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]"
                    required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Status</label>
                <select name="status"
                    class="w-full border rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#3E2B20]">
                    <option value="draft" {{ $cerita->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="publish" {{ $cerita->status == 'publish' ? 'selected' : '' }}>Publish</option>
                    <option value="arsip" {{ $cerita->status == 'arsip' ? 'selected' : '' }}>Arsip</option>
                </select>
            </div>

        </div>

        <div class="flex gap-4 mt-8">
            <button type="submit" class="bg-[#3E2B20] hover:bg-[#5A4032] text-white px-8 py-3 rounded-xl">Update</button>
            <a href="{{ route('admin.cerita.index') }}" class="border border-[#3E2B20] text-[#3E2B20] px-8 py-3 rounded-xl hover:bg-gray-50">Batal</a>
        </div>

    </form>

</div>

@endsection
