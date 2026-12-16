@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya — TokoLokal')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded shadow flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold">Riwayat Pesanan Saya</h1>
            <p class="text-sm text-gray-600">Daftar transaksi yang telah Anda buat di TokoLokal.</p>
        </div>
        <a href="{{ route('checkout.create') }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
            Buat Pesanan Baru
        </a>
    </div>

    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 border-b text-left">
                    <th class="p-3">Kode Pesanan</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Total Harga</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr class="border-b">
                        <td class="p-3 font-medium">{{ $pesanan->kode_pesanan }}</td>
                        <td class="p-3">{{ $pesanan->created_at?->format('d M Y H:i') }}</td>
                        <td class="p-3">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td class="p-3 uppercase text-xs font-semibold">{{ $pesanan->status }}</td>
                        <td class="p-3">
                            <a href="{{ route('pesanan.show', $pesanan) }}" class="text-blue-600 hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $pesanans->links() }}
        </div>
    </div>
</div>
@endsection