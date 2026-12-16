@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 rounded shadow flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">Daftar Kategori Produk</h1>
            <p class="text-sm text-gray-600">Kelompokkan produk UMKM berdasarkan kategori.</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
            + Tambah Kategori
        </a>
    </div>

    <form method="GET" action="{{ route('kategori.index') }}" class="bg-white p-4 rounded shadow flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama atau deskripsi kategori..."
               class="flex-1 min-w-60 rounded border px-3 py-2 text-sm">
        <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-sm text-white hover:bg-gray-900">
            Cari
        </button>
        <a href="{{ route('kategori.index') }}" class="rounded bg-gray-200 px-3 py-2 text-sm hover:bg-gray-300">
            Reset
        </a>
    </form>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 border-b text-left">
                    <th class="p-3">Nama Kategori</th>
                    <th class="p-3">Slug</th>
                    <th class="p-3">Jumlah Produk</th>
                    <th class="p-3">Deskripsi</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $kat)
                    <tr class="border-b">
                        <td class="p-3 font-medium">{{ $kat->nama_kategori }}</td>
                        <td class="p-3 font-mono text-xs text-gray-600">{{ $kat->slug }}</td>
                        <td class="p-3">{{ $kat->produk_count }}</td>
                        <td class="p-3">{{ $kat->deskripsi ?: '-' }}</td>
                        <td class="p-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('kategori.show', $kat) }}" class="rounded bg-gray-200 px-2.5 py-1 text-xs hover:bg-gray-300">
                                    Detail
                                </a>
                                <a href="{{ route('kategori.edit', $kat) }}" class="rounded bg-yellow-500 px-2.5 py-1 text-xs text-white hover:bg-yellow-600">
                                    Edit
                                </a>
                                <form action="{{ route('kategori.destroy', $kat) }}" method="POST"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-red-600 px-2.5 py-1 text-xs text-white hover:bg-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">Data kategori tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $kategori->links() }}
        </div>
    </div>
</div>
@endsection