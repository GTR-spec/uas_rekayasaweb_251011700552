@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4 bg-white border border-slate-200 p-5 rounded-xl shadow-sm">
        <div class="space-y-1">
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl font-bold tracking-tight text-slate-900">TokoLokal — Kelola Produk</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>
            <p class="text-sm text-slate-500">
                Masuk sebagai <span class="font-medium text-slate-700">{{ auth()->user()->name }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('kategori.index') }}"
               class="px-3.5 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-50 transition">
                Kelola Kategori
            </a>
            <a href="{{ route('checkout.create') }}"
               class="px-3.5 py-2 bg-slate-900 text-white rounded-lg text-sm font-medium hover:bg-slate-800 transition">
                Halaman Checkout
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60">
            <h2 class="text-base font-semibold text-slate-800">Tambah Produk Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Lengkapi informasi katalog, harga, stok, dan foto produk.</p>
        </div>

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data"
              class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf

            <div>
                <label for="kategori_id" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <select id="kategori_id" name="kategori_id" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="nama_produk" class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                <input id="nama_produk" type="text" name="nama_produk" value="{{ old('nama_produk') }}"
                       placeholder="Contoh: Basreng Pedas Daun Jeruk" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="harga" class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                <input id="harga" type="number" name="harga" min="100" value="{{ old('harga') }}"
                       placeholder="15000" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 tabular-nums focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div>
                <label for="stok" class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
                <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', 0) }}"
                       required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 tabular-nums focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            </div>

            <div class="md:col-span-2">
                <label for="foto_produk" class="block text-sm font-medium text-slate-700 mb-1">Foto Produk (JPG/PNG, maks. 2 MB)</label>
                <input id="foto_produk" type="file" name="foto_produk"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="md:col-span-2">
                <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          placeholder="Tuliskan deskripsi singkat produk..."
                          class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="md:col-span-2 pt-2 flex justify-end">
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 shadow-sm transition">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>

    <form method="GET" action="{{ route('produk.index') }}"
          class="bg-white border border-slate-200 p-4 rounded-xl shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama atau deskripsi produk..."
               class="md:col-span-2 border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">

        <select name="kategori_id"
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500 transition">
            <option value="">Semua Kategori</option>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}" @selected(($kategoriId ?? '') == $kat->id)>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>

        <div class="flex items-center gap-2">
            <button type="submit"
                    class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-900 transition">
                Cari
            </button>
            <a href="{{ route('produk.index') }}"
               class="px-3.5 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition">
                Reset
            </a>
        </div>
    </form>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-800">Daftar Produk</h2>
            <span class="text-xs text-slate-500">Total: {{ $produk->total() }} produk</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Nama Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($produk as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3">
                                @if ($item->foto_produk)
                                    <img src="{{ asset('storage/' . $item->foto_produk) }}"
                                         alt="{{ $item->nama_produk }}"
                                         class="w-14 h-14 object-cover rounded-lg border border-slate-200">
                                @else
                                    <span class="inline-flex items-center justify-center w-14 h-14 rounded-lg bg-slate-100 text-[11px] text-slate-400">
                                        No Img
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ $item->nama_produk }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $item->kategori?->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-800 tabular-nums">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">
                                @if ($item->stok > 5)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $item->stok }} tersedia
                                    </span>
                                @elseif ($item->stok > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        Sisa {{ $item->stok }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('produk.show', $item) }}"
                                       class="px-2.5 py-1.5 bg-slate-100 text-slate-700 text-xs font-medium rounded-lg hover:bg-slate-200 transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('produk.edit', $item) }}"
                                       class="px-2.5 py-1.5 bg-amber-500 text-white text-xs font-medium rounded-lg hover:bg-amber-600 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('produk.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 bg-rose-600 text-white text-xs font-medium rounded-lg hover:bg-rose-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Belum ada data produk yang ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produk->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/40">
                {{ $produk->links() }}
            </div>
        @endif
    </div>
</div>
@endsection