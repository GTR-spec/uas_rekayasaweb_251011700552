<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-teal-950 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $resolveGambarUrl = function ($produk) {
            $rawPath = $produk->foto_produk
                ?? $produk->gambar
                ?? $produk->foto
                ?? $produk->image
                ?? $produk->gambar_produk
                ?? null;

            if (!is_string($rawPath) || trim($rawPath) === '') {
                return null;
            }

            $path = trim($rawPath);

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            $clean = ltrim($path, '/');

            if (str_starts_with($clean, 'storage/')) {
                return asset($clean);
            }

            if (str_starts_with($clean, 'public/')) {
                return asset('storage/' . substr($clean, 7));
            }

            return asset('storage/' . $clean);
        };
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-teal-100 p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-slate-800 font-medium">
                        Halo, {{ auth()->user()->name }}
                        <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-teal-50 text-teal-800 border border-teal-200">
                            {{ auth()->user()->role }}
                        </span>
                    </p>
                    <p class="text-sm text-slate-600 mt-1">
                        Pilih menu cepat di bawah untuk melanjutkan aktivitas di TokoLokal.
                    </p>
                </div>

                @if (auth()->user()->role !== 'admin')
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('pesanan.index') }}"
                           class="px-4 py-2 rounded-xl bg-teal-50 border border-teal-200 text-teal-800 text-sm font-medium hover:bg-teal-100 transition">
                            Pesanan Saya
                        </a>
                        <a href="{{ route('checkout.create') }}"
                           class="px-4 py-2 rounded-xl bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">
                            Ke Checkout
                        </a>
                    </div>
                @endif
            </div>

            @if (auth()->user()->role === 'admin')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl border border-teal-100 p-5 shadow-sm">
                        <div class="text-sm text-slate-500">Total Produk</div>
                        <div class="text-2xl font-bold text-teal-900 mt-1">{{ $totalProduk ?? 0 }}</div>
                        <a href="{{ route('produk.index') }}" class="inline-block mt-3 text-sm font-medium text-teal-700 hover:text-teal-800 underline">
                            Kelola Produk
                        </a>
                    </div>

                    <div class="bg-white rounded-xl border border-teal-100 p-5 shadow-sm">
                        <div class="text-sm text-slate-500">Total Kategori</div>
                        <div class="text-2xl font-bold text-teal-900 mt-1">{{ $totalKategori ?? 0 }}</div>
                        <a href="{{ route('kategori.index') }}" class="inline-block mt-3 text-sm font-medium text-teal-700 hover:text-teal-800 underline">
                            Kelola Kategori
                        </a>
                    </div>

                    <div class="bg-white rounded-xl border border-teal-100 p-5 shadow-sm">
                        <div class="text-sm text-slate-500">Total Pengguna</div>
                        <div class="text-2xl font-bold text-teal-900 mt-1">{{ $totalUsers ?? 0 }}</div>
                        <a href="{{ route('admin.users.index') }}" class="inline-block mt-3 text-sm font-medium text-teal-700 hover:text-teal-800 underline">
                            Kelola Pengguna
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-teal-100 p-5 shadow-sm flex flex-wrap gap-3">
                    <a href="{{ route('admin.api-dashboard') }}"
                       class="px-4 py-2 rounded-xl bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">
                        Buka API Dashboard
                    </a>
                    <a href="{{ route('admin.pesanan.index') }}"
                       class="px-4 py-2 rounded-xl bg-teal-50 border border-teal-200 text-teal-800 text-sm font-medium hover:bg-teal-100 transition">
                        Kelola Pesanan
                    </a>
                </div>
            @else
                <div class="bg-white rounded-xl border border-teal-100 p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-teal-100 pb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-teal-950">Menu &amp; Produk TokoLokal</h3>
                            <p class="text-sm text-slate-600 mt-0.5">Lihat pilihan menu beserta foto sebelum melakukan checkout.</p>
                        </div>
                        <a href="{{ route('checkout.create') }}"
                           class="px-4 py-2 rounded-xl bg-teal-600 text-white text-sm font-medium hover:bg-teal-700 transition">
                            Pesan Sekarang
                        </a>
                    </div>

                    @php $daftarMenu = $produks ?? collect(); @endphp

                    @if ($daftarMenu->isEmpty())
                        <div class="rounded-xl border border-dashed border-teal-200 bg-teal-50/40 p-8 text-center text-sm text-slate-500">
                            Belum ada menu atau produk yang tersedia saat ini.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach ($daftarMenu as $produk)
                                @php $gambarUrl = $resolveGambarUrl($produk); @endphp
                                <div class="group rounded-xl border border-teal-100 bg-white shadow-2xs hover:shadow-sm hover:border-teal-300 transition overflow-hidden flex flex-col">
                                    <div class="relative h-44 w-full bg-teal-50/50 border-b border-teal-100 overflow-hidden">
                                        @if ($gambarUrl)
                                            <img src="{{ $gambarUrl }}"
                                                 alt="{{ $produk->nama_produk }}"
                                                 class="h-full w-full object-cover group-hover:scale-105 transition duration-200"
                                                 onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                            <div class="hidden h-full w-full items-center justify-center bg-slate-100 text-xs font-medium text-slate-400 flex">
                                                No Img
                                            </div>
                                        @else
                                            <div class="h-full w-full flex items-center justify-center bg-slate-100 text-xs font-medium text-slate-400">
                                                No Img
                                            </div>
                                        @endif

                                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-white/95 text-teal-800 border border-teal-200 shadow-2xs">
                                            {{ $produk->kategori?->nama_kategori ?? 'Umum' }}
                                        </span>
                                    </div>

                                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                                        <div>
                                            <h4 class="font-semibold text-slate-900 text-base line-clamp-1">
                                                {{ $produk->nama_produk }}
                                            </h4>
                                            @if (!empty($produk->deskripsi))
                                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                                                    {{ $produk->deskripsi }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                            <div>
                                                <div class="text-sm font-bold text-teal-700">
                                                    Rp {{ number_format((int) $produk->harga, 0, ',', '.') }}
                                                </div>
                                                <div class="text-[11px] {{ (int) $produk->stok > 0 ? 'text-slate-500' : 'text-rose-600 font-medium' }}">
                                                    Stok: {{ (int) $produk->stok }}
                                                </div>
                                            </div>

                                            @if ((int) $produk->stok > 0)
                                                <a href="{{ route('checkout.create') }}"
                                                   class="px-3 py-1.5 rounded-lg bg-teal-600 text-white text-xs font-medium hover:bg-teal-700 transition">
                                                    Pilih Menu
                                                </a>
                                            @else
                                                <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-400 text-xs font-medium cursor-not-allowed">
                                                    Habis
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>