@extends('layouts.app')

@section('title', 'Checkout Pesanan')

@section('content')
<div class="space-y-8">
    <div class="bg-white p-5 rounded shadow flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">Checkout Pesanan — TokoLokal</h1>
            <p class="text-sm text-gray-600">
                Isi data penerima dan tentukan jumlah (`qty`) produk UMKM yang ingin dipesan.
            </p>
        </div>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('produk.index') }}" class="rounded bg-gray-200 px-3 py-2 text-sm hover:bg-gray-300">
                Kembali ke Kelola Produk
            </a>
        @endif
    </div>

    @if ($produk->isEmpty())
        <div class="bg-white p-6 rounded shadow text-center text-gray-600">
            Saat ini belum ada produk yang tersedia (stok habis atau belum ditambahkan).
        </div>
    @else
        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            {{-- Kolom Kiri & Tengah: Daftar Produk & Qty --}}
            <div class="lg:col-span-2 bg-white p-6 rounded shadow space-y-4">
                <div class="flex items-center justify-between border-b pb-3">
                    <h2 class="text-lg font-semibold">Pilih Produk</h2>
                    <span class="text-xs text-gray-500">Total dihitung otomatis oleh server</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b text-left">
                                <th class="p-3">Produk</th>
                                <th class="p-3">Harga</th>
                                <th class="p-3">Stok</th>
                                <th class="p-3 w-36">Jumlah (Qty)</th>
                                <th class="p-3 text-right">Perkiraan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $index => $item)
                                @php
                                    $oldQty = (int) old("items.$index.qty", 0);
                                @endphp
                                <tr class="border-b produk-row" data-harga="{{ (int) $item->harga }}">
                                    <td class="p-3">
                                        <div class="flex items-center gap-3">
                                            @if ($item->foto_produk)
                                                <img src="{{ asset('storage/' . $item->foto_produk) }}"
                                                     alt="{{ $item->nama_produk }}"
                                                     class="h-12 w-12 rounded object-cover shrink-0">
                                            @else
                                                <div class="h-12 w-12 rounded bg-gray-100 flex items-center justify-center text-xs text-gray-400 shrink-0">
                                                    N/A
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-medium">{{ $item->nama_produk }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $item->kategori?->nama_kategori ?? 'Tanpa Kategori' }}
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="items[{{ $index }}][produk_id]" value="{{ $item->id }}">
                                    </td>
                                    <td class="p-3 whitespace-nowrap">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3 whitespace-nowrap">
                                        {{ $item->stok }}
                                    </td>
                                    <td class="p-3">
                                        <input type="number"
                                               name="items[{{ $index }}][qty]"
                                               value="{{ $oldQty }}"
                                               min="0"
                                               max="{{ $item->stok }}"
                                               class="qty-input w-24 rounded border px-2.5 py-1.5 text-sm">
                                    </td>
                                    <td class="p-3 text-right font-medium whitespace-nowrap row-subtotal">
                                        Rp {{ number_format((int) $item->harga * $oldQty, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Kolom Kanan: Data Penerima & Ringkasan --}}
            <div class="bg-white p-6 rounded shadow space-y-4 h-fit">
                <h2 class="text-lg font-semibold border-b pb-3">Data Penerima</h2>

                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input id="nama_lengkap"
                           type="text"
                           name="nama_lengkap"
                           value="{{ old('nama_lengkap', $pelanggan->nama_lengkap ?? auth()->user()->name) }}"
                           required
                           class="w-full rounded border px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-medium mb-1">No. Telepon / WhatsApp</label>
                    <input id="no_telepon"
                           type="text"
                           name="no_telepon"
                           value="{{ old('no_telepon', $pelanggan->no_telepon ?? '') }}"
                           required
                           class="w-full rounded border px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium mb-1">Alamat Pengiriman</label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="3"
                              required
                              class="w-full rounded border px-3 py-2 text-sm">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-medium mb-1">Catatan Pesanan (Opsional)</label>
                    <textarea id="catatan"
                              name="catatan"
                              rows="2"
                              class="w-full rounded border px-3 py-2 text-sm">{{ old('catatan') }}</textarea>
                </div>

                <div class="border-t pt-4 space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Item Dipilih</span>
                        <span id="total-qty">0</span>
                    </div>
                    <div class="flex justify-between text-base font-bold">
                        <span>Perkiraan Total</span>
                        <span id="total-harga">Rp 0</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Buat Pesanan
                </button>
            </div>
        </form>
    @endif

    {{-- Riwayat Pesanan Terbaru --}}
    <div class="bg-white p-6 rounded shadow space-y-4">
        <h2 class="text-lg font-semibold">Riwayat Pesanan Terakhir</h2>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-left">
                        <th class="p-3">Kode Pesanan</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Jumlah Item</th>
                        <th class="p-3">Total Harga</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPesanan as $order)
                        <tr class="border-b">
                            <td class="p-3 font-medium">{{ $order->kode_pesanan }}</td>
                            <td class="p-3">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="p-3">{{ $order->detail_pesanan_count }}</td>
                            <td class="p-3">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="p-3 uppercase">{{ $order->status }}</td>
                            <td class="p-3">
                                <a href="{{ route('pesanan.show', $order) }}"
                                   class="rounded bg-gray-200 px-3 py-1 text-xs hover:bg-gray-300">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-5 text-center text-gray-500">Belum ada riwayat pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('.produk-row');
    const totalQtyEl = document.getElementById('total-qty');
    const totalHargaEl = document.getElementById('total-harga');

    const formatRupiah = (angka) => 'Rp ' + Number(angka || 0).toLocaleString('id-ID');

    const hitungRingkasan = () => {
        let totalQty = 0;
        let totalHarga = 0;

        rows.forEach((row) => {
            const harga = Number(row.dataset.harga || 0);
            const input = row.querySelector('.qty-input');
            const subtotalEl = row.querySelector('.row-subtotal');

            let qty = parseInt(input.value, 10);
            if (isNaN(qty) || qty < 0) {
                qty = 0;
            }

            const subtotal = harga * qty;
            totalQty += qty;
            totalHarga += subtotal;

            if (subtotalEl) {
                subtotalEl.textContent = formatRupiah(subtotal);
            }
        });

        if (totalQtyEl) totalQtyEl.textContent = totalQty;
        if (totalHargaEl) totalHargaEl.textContent = formatRupiah(totalHarga);
    };

    rows.forEach((row) => {
        const input = row.querySelector('.qty-input');
        input.addEventListener('input', hitungRingkasan);
        input.addEventListener('change', hitungRingkasan);
    });

    hitungRingkasan();
});
</script>
@endsection