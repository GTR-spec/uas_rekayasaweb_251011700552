@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded shadow flex items-center justify-between">
        <h1 class="text-xl font-bold">Tambah Kategori Baru</h1>
        <a href="{{ route('kategori.index') }}" class="rounded bg-gray-200 px-3 py-2 text-sm hover:bg-gray-300">
            Kembali
        </a>
    </div>

    <form action="{{ route('kategori.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label for="nama_kategori" class="block text-sm font-medium mb-1">Nama Kategori</label>
            <input id="nama_kategori" type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                   required class="w-full rounded border px-3 py-2 text-sm">
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi (Opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                      class="w-full rounded border px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Simpan Kategori
            </button>
            <a href="{{ route('kategori.index') }}" class="rounded bg-gray-200 px-4 py-2 text-sm hover:bg-gray-300">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection