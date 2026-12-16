@extends('layouts.app')

@section('title', 'Dashboard API Produk — TokoLokal')

@section('content')
<div class="max-w-6xl mx-auto space-y-6"
     data-api-base="{{ url('/api/v1/produk') }}"
     data-api-token="{{ session('api_token') ?? '' }}"
     data-csrf-token="{{ csrf_token() }}">

    <div class="bg-white p-5 rounded shadow flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">Dashboard Ringkasan Produk (Via REST API v1)</h1>
            <p class="text-sm text-gray-600">Memuat data secara asinkron menggunakan endpoint <code>/api/v1/produk</code>.</p>
        </div>
        <div class="flex items-center gap-2">
            <button id="btnReload" type="button"
                    class="px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700 disabled:opacity-50">
                Muat Ulang
            </button>
            <a href="{{ route('produk.index') }}"
               class="px-3 py-2 bg-gray-200 text-sm rounded hover:bg-gray-300">
                Kelola Produk (Web)
            </a>
        </div>
    </div>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded shadow">
            <p class="text-xs text-gray-500">Total Produk Terdaftar</p>
            <p id="statTotal" class="text-2xl font-bold mt-1">-</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-xs text-gray-500">Produk Tersedia (Halaman Ini)</p>
            <p id="statTersedia" class="text-2xl font-bold mt-1 text-green-700">-</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-xs text-gray-500">Total Nilai Stok (Halaman Ini)</p>
            <p id="statNilaiStok" class="text-2xl font-bold mt-1">-</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white p-4 rounded shadow flex flex-wrap gap-3 items-center">
        <input id="filterQuery" type="text" placeholder="Cari nama/deskripsi..."
               class="border rounded px-3 py-2 text-sm flex-1 min-w-[200px]">
        <label class="inline-flex items-center gap-2 text-sm">
            <input id="filterStok" type="checkbox" class="rounded border-gray-300">
            <span>Hanya stok tersedia</span>
        </label>
        <button id="btnCari" type="button"
                class="px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-900 disabled:opacity-50">
            Terapkan
        </button>
    </div>

    {{-- Indikator Loading --}}
    <div id="loadingBox" class="hidden bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded text-sm">
        Memuat data produk dari API...
    </div>

    {{-- Penanganan Galat --}}
    <div id="errorBox" class="hidden bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm">
        <p class="font-semibold">Gagal memuat data</p>
        <p id="errorMessage" class="mt-1"></p>
    </div>

    {{-- Daftar Terbaru --}}
    <div class="bg-white p-6 rounded shadow overflow-x-auto">
        <h2 class="text-lg font-semibold mb-4">Daftar Produk Terbaru</h2>
        <table class="w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-50 border-b text-left">
                    <th class="p-3">Nama Produk</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Stok</th>
                    <th class="p-3">Status</th>
                </tr>
            </thead>
            <tbody id="produkTableBody">
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Belum ada data dimuat.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.querySelector('[data-api-base]');
    if (!container) return;

    const apiBase = container.dataset.apiBase;
    const apiToken = (container.dataset.apiToken || '').trim();
    const csrfToken = (container.dataset.csrfToken || '').trim();

    const loadingBox = document.getElementById('loadingBox');
    const errorBox = document.getElementById('errorBox');
    const errorMessage = document.getElementById('errorMessage');
    const tbody = document.getElementById('produkTableBody');

    const filterQuery = document.getElementById('filterQuery');
    const filterStok = document.getElementById('filterStok');
    const btnCari = document.getElementById('btnCari');
    const btnReload = document.getElementById('btnReload');

    const statTotal = document.getElementById('statTotal');
    const statTersedia = document.getElementById('statTersedia');
    const statNilaiStok = document.getElementById('statNilaiStok');

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function setLoading(isLoading) {
        loadingBox.classList.toggle('hidden', !isLoading);
        btnCari.disabled = isLoading;
        btnReload.disabled = isLoading;
    }

    function showError(msg) {
        errorMessage.textContent = msg;
        errorBox.classList.remove('hidden');
    }

    function clearError() {
        errorBox.classList.add('hidden');
        errorMessage.textContent = '';
    }

    function renderStats(items, meta) {
        statTotal.textContent = meta?.total ?? items.length;
        const tersediaCount = items.filter(i => Number(i.stok) > 0).length;
        statTersedia.textContent = tersediaCount;
        const nilaiStok = items.reduce((acc, i) => acc + (Number(i.harga) * Number(i.stok)), 0);
        statNilaiStok.textContent = formatRupiah(nilaiStok);
    }

    function renderRows(items) {
        if (!items.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada produk yang sesuai filter.</td></tr>';
            return;
        }

        tbody.innerHTML = items.map(item => {
            const stok = Number(item.stok) || 0;
            const badge = stok > 0
                ? '<span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800">Tersedia</span>'
                : '<span class="px-2 py-0.5 text-xs rounded bg-red-100 text-red-800">Habis</span>';

            return `
                <tr class="border-b">
                    <td class="p-3 font-medium">${escapeHtml(item.nama_produk)}</td>
                    <td class="p-3">${escapeHtml(item.kategori?.nama_kategori ?? '-')}</td>
                    <td class="p-3 whitespace-nowrap">${formatRupiah(item.harga)}</td>
                    <td class="p-3 whitespace-nowrap">${stok}</td>
                    <td class="p-3 whitespace-nowrap">${badge}</td>
                </tr>
            `;
        }).join('');
    }

    async function muatProduk() {
        clearError();
        setLoading(true);

        const params = new URLSearchParams();
        params.set('per_page', '10');
        if (filterQuery.value.trim() !== '') {
            params.set('q', filterQuery.value.trim());
        }
        if (filterStok.checked) {
            params.set('stok_tersedia', '1');
        }

        const headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        if (csrfToken) {
            headers['X-CSRF-TOKEN'] = csrfToken;
        }
        if (apiToken) {
            headers['Authorization'] = `Bearer ${apiToken}`;
        }

        try {
            const response = await fetch(`${apiBase}?${params.toString()}`, {
                method: 'GET',
                credentials: 'same-origin',
                headers
            });

            const payload = await response.json().catch(() => null);

            if (!response.ok || payload?.success === false) {
                const pesan = payload?.message || `Permintaan gagal dengan kode status ${response.status}.`;
                throw new Error(pesan);
            }

            const items = payload?.data?.items ?? payload?.data ?? [];
            const meta = payload?.data?.meta ?? { total: items.length };
            renderStats(Array.isArray(items) ? items : [], meta);
            renderRows(Array.isArray(items) ? items : []);
        } catch (err) {
            renderStats([], { total: 0 });
            tbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-red-600">Gagal menampilkan daftar produk.</td></tr>';
            showError(err.message || 'Terjadi kesalahan jaringan saat menghubungi server.');
        } finally {
            setLoading(false);
        }
    }

    btnCari.addEventListener('click', muatProduk);
    btnReload.addEventListener('click', muatProduk);
    filterQuery.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            muatProduk();
        }
    });

    muatProduk();
});
</script>
@endsection