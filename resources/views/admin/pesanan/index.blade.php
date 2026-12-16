@extends('layouts.app')

@section('title', 'Kelola Pesanan User — Admin TokoLokal')

@section('content')
@php
    $filterUserId = request('user_id');
    $filterUser = $filterUserId ? \App\Models\User::find($filterUserId) : null;
@endphp

<div class="max-w-6xl mx-auto space-y-6">
    <div class="bg-white p-5 rounded shadow flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold">Daftar Pesanan User</h1>
            <p class="text-sm text-gray-600">
                @if ($filterUser)
                    Menampilkan riwayat pesanan milik user: <span class="font-semibold text-gray-900">{{ $filterUser->name }}</span> ({{ $filterUser->email }}).
                @else
                    Lihat seluruh pesanan pelanggan, rincian produk, dan ubah status transaksi.
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 bg-gray-200 text-sm rounded hover:bg-gray-300">
                Kelola User
            </a>
            <a href="{{ route('dashboard') }}" class="px-3 py-2 bg-gray-200 text-sm rounded hover:bg-gray-300">
                Dashboard
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('admin.pesanan.index') }}" class="bg-white p-4 rounded shadow flex flex-wrap gap-3">
        @if (request()->filled('user_id'))
            <input type="hidden" name="user_id" value="{{ request('user_id') }}">
        @endif

        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Cari kode pesanan, nama pelanggan, atau email user..."
               class="border rounded px-3 py-2 text-sm flex-1 min-w-[240px]">

        <select name="status" class="border rounded px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach (['pending', 'dibayar', 'diproses', 'selesai', 'dibatalkan'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>

        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-900">
            Filter
        </button>

        @if (request()->filled('q') || request()->filled('status') || request()->filled('user_id'))
            <a href="{{ route('admin.pesanan.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm rounded hover:bg-gray-300">
                Reset
            </a>
        @endif
    </form>

    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 border-b text-left">
                    <th class="p-3">Kode</th>
                    <th class="p-3">User & Pelanggan</th>
                    <th class="p-3">Rincian Item</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Update Status</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr class="border-b align-top">
                        <td class="p-3 font-medium whitespace-nowrap">
                            <div>{{ $pesanan->kode_pesanan }}</div>
                            <div class="text-xs text-gray-500">{{ $pesanan->created_at?->format('d M Y H:i') }}</div>
                        </td>
                        <td class="p-3">
                            <div class="font-medium">{{ $pesanan->pelanggan?->nama_lengkap ?? ($pesanan->pelanggan?->user?->name ?? '-') }}</div>
                            <div class="text-xs text-gray-500">{{ $pesanan->pelanggan?->user?->email ?? '-' }}</div>
                            @if ($pesanan->pelanggan?->no_telepon)
                                <div class="text-xs text-gray-500">{{ $pesanan->pelanggan->no_telepon }}</div>
                            @endif
                        </td>
                        <td class="p-3">
                            <ul class="list-disc list-inside text-xs space-y-0.5">
                                @foreach ($pesanan->detailPesanan as $detail)
                                    <li>
                                        {{ $detail->produk?->nama_produk ?? 'Produk' }}
                                        (x{{ $detail->qty }}) — Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="p-3 font-semibold whitespace-nowrap">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="p-3 whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border rounded px-2 py-1 text-xs">
                                    @foreach (['pending', 'dibayar', 'diproses', 'selesai', 'dibatalkan'] as $st)
                                        <option value="{{ $st }}" @selected($pesanan->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-2.5 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                                    Simpan
                                </button>
                            </form>
                        </td>
                        <td class="p-3 whitespace-nowrap">
                            <a href="{{ route('pesanan.show', $pesanan) }}" class="text-blue-600 hover:underline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">Belum ada pesanan user yang tercatat.</td>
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