@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded shadow flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold">Tambah Produk Baru</h1>
            <p class="text-sm text-gray-600">Unggah foto produk (JPG/PNG, maks. 2 MB) dan lengkapi detail produk.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="rounded bg-gray-200 px-3 py-2 text-sm hover:bg-gray-300">
            Kembali
        </a>
    </div>

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label for="kategori_id" class="block text-sm font-medium mb-1">Kategori</label>
            <select id="kategori_id" name="kategori_id" required class="w-full rounded border px-3 py-2 text-sm">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $kat)
                    <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="nama_produk" class="block text-sm font-medium mb-1">Nama Produk</label>
            <input id="nama_produk" type="text" name="nama_produk" value="{{ old('nama_produk') }}"
                   required class="w-full rounded border px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="harga" class="block text-sm font-medium mb-1">Harga (Rp)</label>
                <input id="harga" type="number" name="harga" min="100" value="{{ old('harga') }}"
                       required class="w-full rounded border px-3 py-2 text-sm">
            </div>

            <div>
                <label for="stok" class="block text-sm font-medium mb-1">Stok</label>
                <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', 0) }}"
                       required class="w-full rounded border px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label for="foto_produk" class="block text-sm font-medium mb-1">Foto Produk (JPG/PNG, maks. 2 MB)</label>
            <input id="foto_produk" type="file" name="foto_produk"
                   accept=".jpg,.jpeg,.png,image/jpeg,image/png" required
                   class="w-full rounded border px-3 py-2 text-sm">
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium mb-1">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
                      class="w-full rounded border px-3 py-2 text-sm">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Simpan Produk
            </button>
            <a href="{{ route('produk.index') }}" class="rounded bg-gray-200 px-4 py-2 text-sm hover:bg-gray-300">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection