@extends('layouts.app')

@section('title', 'Checkout Produk — TokoLokal')

@section('content')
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

<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded-xl border border-teal-100 shadow-sm flex items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Checkout Pesanan</h1>
            <p class="text-sm text-slate-600">Pilih produk, masukkan jumlah (0 untuk tidak memilih), dan lengkapi data pengiriman.</p>
        </div>
        <a href="{{ route('pesanan.index') }}"
           class="px-4 py-2 bg-teal-50 text-teal-800 border border-teal-200 text-sm font-medium rounded-lg hover:bg-teal-100 transition">
            Riwayat Pesanan
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
            <p class="font-semibold">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside mt-1 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6" id="checkout-form">
        @csrf

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-semibold text-teal-900">Informasi Pelanggan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <label for="nama_lengkap" class="block font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="nama_lengkap" type="text" name="nama_lengkap"
                           value="{{ old('nama_lengkap', $pelanggan->nama_lengkap ?? auth()->user()->name) }}"
                           required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                </div>
                <div>
                    <label for="no_telepon" class="block font-medium text-slate-700 mb-1">No. Telepon</label>
                    <input id="no_telepon" type="text" name="no_telepon"
                           value="{{ old('no_telepon', $pelanggan->no_telepon ?? '') }}"
                           required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                </div>
            </div>

            <div class="text-sm">
                <label for="alamat" class="block font-medium text-slate-700 mb-1">Alamat Pengiriman</label>
                <textarea id="alamat" name="alamat" rows="2" required
                          class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-teal-600 focus:ring-teal-600">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
            </div>

            <div class="text-sm">
                <label for="catatan" class="block font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
                <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <h2 class="text-base font-semibold text-teal-900 mb-4">Pilih Produk</h2>

            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-teal-50/70 border-b border-teal-100 text-left text-teal-950">
                        <th class="p-3">Pilih</th>
                        <th class="p-3">Gambar</th>
                        <th class="p-3">Produk</th>
                        <th class="p-3">Kategori</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3">Stok</th>
                        <th class="p-3">Qty</th>
                        <th class="p-3">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produks as $produk)
                        @php
                            $oldQty = old("items.{$produk->id}.qty");
                            $isChecked = (bool) old("items.{$produk->id}.selected", false);
                            $rawQty = $oldQty !== null ? (int) $oldQty : 0;
                            $qtyVal = $produk->stok > 0 ? max(0, min($rawQty, (int) $produk->stok)) : 0;
                            $activeItem = $isChecked && $qtyVal > 0 && $produk->stok > 0;
                            $subtotalVal = $activeItem ? ((int) $produk->harga * $qtyVal) : 0;
                            $gambarUrl = $resolveGambarUrl($produk);
                        @endphp
                        <tr class="border-b border-slate-100 hover:bg-teal-50/30 transition" data-row>
                            <td class="p-3">
                                <input type="checkbox" name="items[{{ $produk->id }}][selected]" value="1"
                                       @checked($activeItem) @disabled($produk->stok < 1)
                                       data-item-checkbox
                                       class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @if ($gambarUrl)
                                    <img src="{{ $gambarUrl }}"
                                         alt="{{ $produk->nama_produk }}"
                                         class="w-14 h-14 object-cover rounded-lg border border-teal-100 bg-slate-50"
                                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                    <div class="hidden w-14 h-14 rounded-lg border border-slate-200 bg-slate-100 text-[11px] text-slate-400 flex items-center justify-center text-center px-1">
                                        No Img
                                    </div>
                                @else
                                    <div class="w-14 h-14 rounded-lg border border-slate-200 bg-slate-100 text-[11px] text-slate-400 flex items-center justify-center text-center px-1">
                                        No Img
                                    </div>
                                @endif
                            </td>
                            <td class="p-3 font-medium text-slate-900">{{ $produk->nama_produk }}</td>
                            <td class="p-3 text-slate-600">{{ $produk->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="p-3 whitespace-nowrap text-slate-800" data-price="{{ (int) $produk->harga }}">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </td>
                            <td class="p-3 whitespace-nowrap text-slate-700">{{ $produk->stok }}</td>
                            <td class="p-3 whitespace-nowrap">
                                <input type="number" name="items[{{ $produk->id }}][qty]"
                                       min="0" max="{{ max(0, (int) $produk->stok) }}"
                                       value="{{ $qtyVal }}"
                                       @disabled($produk->stok < 1)
                                       data-item-qty
                                       class="w-20 border border-slate-300 rounded-lg px-2 py-1 text-sm focus:border-teal-600 focus:ring-teal-600">
                            </td>
                            <td class="p-3 whitespace-nowrap font-semibold text-teal-800" data-item-subtotal>
                                Rp {{ number_format($subtotalVal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-4 text-center text-slate-500">Belum ada produk tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white p-5 rounded-xl border border-teal-100 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div class="text-sm">
                <span class="text-slate-600">Estimasi Total:</span>
                <span id="estimasi-total" class="text-lg font-bold text-teal-700 ml-2">Rp 0</span>
            </div>
            <button type="submit"
                    class="px-5 py-2.5 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition shadow-2xs">
                Buat Pesanan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('[data-row]');
    const totalEl = document.getElementById('estimasi-total');

    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function recalculate() {
        let grandTotal = 0;

        rows.forEach((row) => {
            const checkbox = row.querySelector('[data-item-checkbox]');
            const qtyInput = row.querySelector('[data-item-qty]');
            const priceEl = row.querySelector('[data-price]');
            const subtotalEl = row.querySelector('[data-item-subtotal]');

            if (!checkbox || !qtyInput || !priceEl || !subtotalEl) return;

            const price = parseInt(priceEl.dataset.price || '0', 10);
            const maxStock = parseInt(qtyInput.getAttribute('max') || '0', 10);
            let qty = parseInt(qtyInput.value || '0', 10);

            if (Number.isNaN(qty) || qty < 0) qty = 0;
            if (qty > maxStock) qty = maxStock;

            if (qty === 0 || checkbox.disabled) {
                qty = 0;
                checkbox.checked = false;
            } else if (checkbox.checked && qty < 1) {
                qty = 1;
            }

            qtyInput.value = qty;

            const subtotal = checkbox.checked && qty > 0 ? price * qty : 0;
            subtotalEl.textContent = formatRupiah(subtotal);

            if (checkbox.checked && qty > 0) {
                grandTotal += subtotal;
            }
        });

        if (totalEl) {
            totalEl.textContent = formatRupiah(grandTotal);
        }
    }

    rows.forEach((row) => {
        const checkbox = row.querySelector('[data-item-checkbox]');
        const qtyInput = row.querySelector('[data-item-qty]');

        if (checkbox) {
            checkbox.addEventListener('change', function () {
                if (checkbox.checked && !checkbox.disabled && qtyInput) {
                    const currentQty = parseInt(qtyInput.value || '0', 10);
                    if (currentQty < 1) {
                        qtyInput.value = 1;
                    }
                }
                recalculate();
            });
        }

        if (qtyInput) {
            qtyInput.addEventListener('input', function () {
                const currentQty = parseInt(qtyInput.value || '0', 10);
                if (checkbox && !checkbox.disabled) {
                    checkbox.checked = currentQty > 0;
                }
                recalculate();
            });
        }
    });

    recalculate();
});
</script>
@endsection