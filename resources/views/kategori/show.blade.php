@extends('layouts.app')

@section('title', 'Detail Kategori — ' . $kategori->nama_kategori)

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 rounded shadow flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">{{ $kategori->nama_kategori }}</h1>
            <p class="text-sm text-gray-600">{{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('kategori.edit', $kategori) }}" class="rounded bg-yellow-500 px-3 py-2 text-sm text-white hover:bg-yellow-600">
                Edit
            </a>
            <a href="{{ route('kategori.index') }}" class="rounded bg-gray-200 px-3 py-2 text-sm hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow space-y-4">
        <h2 class="text-lg font-semibold">Produk dalam Kategori Ini</h2>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-left">
                        <th class="p-3">Nama Produk</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr class="border-b">
                            <td class="p-3 font-medium">{{ $item->nama_produk }}</td>
                            <td class="p-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="p-3">{{ $item->stok }}</td>
                            <td class="p-3">
                                <a href="{{ route('produk.show', $item) }}" class="rounded bg-gray-200 px-2.5 py-1 text-xs hover:bg-gray-300">
                                    Lihat Produk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-5 text-center text-gray-500">Belum ada produk di kategori ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $produk->links() }}
        </div>
    </div>
</div>
@endsection