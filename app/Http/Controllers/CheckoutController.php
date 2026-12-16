<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index(Request $request, ?User $user = null)
    {
        $authUser = auth()->user();
        $targetUser = ($authUser?->role === 'admin' && $user) ? $user : $authUser;

        if ($authUser?->role === 'admin' && ! $user && $request->filled('user_id')) {
            $targetUser = User::find($request->integer('user_id')) ?? $authUser;
        }

        $pelanggan = $targetUser?->pelanggan;

        $pesanans = $pelanggan
            ? Pesanan::with(['pelanggan.user', 'detailPesanan.produk'])
                ->where('pelanggan_id', $pelanggan->id)
                ->latest()
                ->paginate(10)
            : Pesanan::query()->whereRaw('1 = 0')->paginate(10);

        return view('pesanan.index', compact('pesanans', 'targetUser'));
    }

    public function create()
    {
        if (auth()->user()?->role === 'admin') {
            return redirect()
                ->route('admin.pesanan.index')
                ->with('error', 'Akun admin tidak diizinkan membuat pesanan, tetapi tetap dapat melihat riwayat pesanan user.');
        }

        $user = auth()->user();
        $pelanggan = $user->pelanggan;

        $produks = Produk::with('kategori')
            ->where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        $riwayatPesanan = $pelanggan
            ? Pesanan::withCount('detailPesanan')
                ->where('pelanggan_id', $pelanggan->id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        return view('checkout.create', compact('pelanggan', 'produks', 'riwayatPesanan'));
    }

    public function store(Request $request)
    {
        if (auth()->user()?->role === 'admin') {
            return redirect()
                ->route('admin.pesanan.index')
                ->with('error', 'Akun admin tidak diizinkan membuat pesanan.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'no_telepon' => ['required', 'string', 'max:25'],
            'alamat' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'array'],
            'items.*.selected' => ['nullable'],
            'items.*.qty' => ['nullable', 'integer', 'min:0'],
        ]);

        $selectedItems = collect($validated['items'])
            ->filter(fn ($item) => is_array($item) && ! empty($item['selected']) && (int) ($item['qty'] ?? 0) > 0);

        if ($selectedItems->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Centang minimal satu produk dan isi jumlah lebih dari 0.');
        }

        try {
            $pesanan = DB::transaction(function () use ($validated, $selectedItems) {
                $user = auth()->user();

                $pelanggan = Pelanggan::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nama_lengkap' => $validated['nama_lengkap'],
                        'no_telepon' => $validated['no_telepon'],
                        'alamat' => $validated['alamat'],
                    ]
                );

                $totalHarga = 0;
                $rows = [];

                foreach ($selectedItems as $produkId => $inputItem) {
                    $qty = (int) $inputItem['qty'];
                    $produk = Produk::lockForUpdate()->findOrFail((int) $produkId);

                    if ($produk->stok < $qty) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok}).");
                    }

                    $hargaSatuan = (int) $produk->harga;
                    $subtotal = $hargaSatuan * $qty;
                    $totalHarga += $subtotal;

                    $produk->decrement('stok', $qty);

                    $rows[] = [
                        'produk_id' => $produk->id,
                        'qty' => $qty,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal' => $subtotal,
                    ];
                }

                $pesanan = Pesanan::create([
                    'kode_pesanan' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                    'pelanggan_id' => $pelanggan->id,
                    'total_harga' => $totalHarga,
                    'status' => 'pending',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                foreach ($rows as $row) {
                    DetailPesanan::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $row['produk_id'],
                        'qty' => $row['qty'],
                        'harga_satuan' => $row['harga_satuan'],
                        'subtotal' => $row['subtotal'],
                    ]);
                }

                return $pesanan;
            });

            return redirect()
                ->route('pesanan.show', $pesanan)
                ->with('success', "Pesanan {$pesanan->kode_pesanan} berhasil dibuat.");
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

    public function show(Pesanan $pesanan)
    {
        $user = auth()->user();
        $pelangganId = $user->pelanggan?->id;

        if ($user->role !== 'admin' && $pesanan->pelanggan_id !== $pelangganId) {
            abort(403);
        }

        $pesanan->load(['pelanggan.user', 'detailPesanan.produk']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function adminIndex(Request $request)
    {
        $query = Pesanan::with(['pelanggan.user', 'detailPesanan.produk'])->latest();

        $status = $request->string('status')->trim()->toString();
        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($request->filled('user_id')) {
            $userId = $request->integer('user_id');
            $query->whereHas('pelanggan', fn ($p) => $p->where('user_id', $userId));
        }

        $search = $request->string('q')->trim()->toString();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($p) use ($search) {
                        $p->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($u) use ($search) {
                                $u->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $pesanans = $query->paginate(15)->withQueryString();

        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,dibayar,diproses,selesai,dibatalkan'],
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use ($pesanan, $newStatus) {
            $pesanan->loadMissing('detailPesanan');
            $previousStatus = $pesanan->status;

            if ($previousStatus !== 'dibatalkan' && $newStatus === 'dibatalkan') {
                foreach ($pesanan->detailPesanan as $detail) {
                    Produk::where('id', $detail->produk_id)->increment('stok', $detail->qty);
                }
            }

            $pesanan->update([
                'status' => $newStatus,
            ]);
        });

        return back()->with('success', "Status pesanan {$pesanan->kode_pesanan} diperbarui menjadi {$newStatus}.");
    }
}