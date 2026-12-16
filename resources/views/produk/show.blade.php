@extends('layouts.app')

@section('title', 'Detail Produk — ' . $produk->nama_produk)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded shadow flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">{{ $produk->nama_produk }}</h1>
            <p class="text-sm text-gray-600">Kategori: {{ $produk->kategori?->nama_kategori ?? '-' }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('produk.edit', $produk) }}"
               class="rounded bg-yellow-500 px-3 py-2 text-sm text-white hover:bg-yellow-600">
                Edit
            </a>
            <form action="{{ route('produk.destroy', $produk) }}" method="POST"
                  onsubmit="return confirm('Hapus produk dan foto terkait?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="rounded bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">
                    Hapus
                </button>
            </form>
            <a href="{{ route('produk.index') }}"
               class="rounded bg-gray-200 px-3 py-2 text-sm hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            @if ($produk->foto_produk)
                <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                     alt="{{ $produk->nama_produk }}"
                     class="w-full h-60 rounded object-cover border">
            @else
                <div class="w-full h-60 rounded bg-gray-100 flex items-center justify-center text-sm text-gray-400">
                    Tidak ada foto
                </div>
            @endif
        </div>

        <div class="md:col-span-2 space-y-3 text-sm">
            <p><span class="text-gray-500">Slug:</span> <span class="font-mono">{{ $produk->slug }}</span></p>
            <p>
                <span class="text-gray-500">Harga:</span>
                <span class="text-lg font-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
            </p>
            <p>
                <span class="text-gray-500">Stok Tersedia:</span>
                <span class="font-semibold">{{ $produk->stok }}</span>
                @if ($produk->stok > 0)
                    <span class="ml-2 rounded bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                        Tersedia
                    </span>
                @else
                    <span class="ml-2 rounded bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                        Habis
                    </span>
                @endif
            </p>
            <div>
                <p class="text-gray-500 mb-1">Deskripsi:</p>
                <p class="text-gray-800 whitespace-pre-line">{{ $produk->deskripsi ?: '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection