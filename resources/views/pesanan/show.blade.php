@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' — TokoLokal')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded shadow flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold">Detail Pesanan {{ $pesanan->kode_pesanan }}</h1>
            <p class="text-sm text-gray-600">
                Dibuat pada {{ $pesanan->created_at?->format('d M Y H:i') }} —
                Status: <span class="font-semibold uppercase">{{ $pesanan->status }}</span>
            </p>
        </div>
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.pesanan.index') : route('pesanan.index') }}"
           class="px-3 py-2 bg-gray-200 text-sm rounded hover:bg-gray-300">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white p-5 rounded shadow space-y-1.5 text-sm">
        <h2 class="font-semibold text-base mb-2">Informasi User & Pelanggan</h2>
        <p><span class="text-gray-500">Nama Pelanggan:</span> {{ $pesanan->pelanggan?->nama_lengkap ?? '-' }}</p>
        <p><span class="text-gray-500">Nama Akun User:</span> {{ $pesanan->pelanggan?->user?->name ?? '-' }}</p>
        <p><span class="text-gray-500">Email User:</span> {{ $pesanan->pelanggan?->user?->email ?? '-' }}</p>
        <p><span class="text-gray-500">No. Telepon:</span> {{ $pesanan->pelanggan?->no_telepon ?? '-' }}</p>
        <p><span class="text-gray-500">Alamat Pengiriman:</span> {{ $pesanan->pelanggan?->alamat ?? '-' }}</p>
        @if ($pesanan->catatan)
            <p><span class="text-gray-500">Catatan:</span> {{ $pesanan->catatan }}</p>
        @endif
    </div>

    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <h2 class="font-semibold text-base mb-4">Rincian Produk</h2>
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 border-b text-left">
                    <th class="p-3">Produk</th>
                    <th class="p-3">Harga Satuan</th>
                    <th class="p-3">Qty</th>
                    <th class="p-3">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanan->detailPesanan as $detail)
                    <tr class="border-b">
                        <td class="p-3 font-medium">{{ $detail->produk?->nama_produk ?? 'Produk' }}</td>
                        <td class="p-3">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="p-3">{{ $detail->qty }}</td>
                        <td class="p-3">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-50 font-semibold">
                    <td colspan="3" class="p-3 text-right">Total Harga</td>
                    <td class="p-3">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection