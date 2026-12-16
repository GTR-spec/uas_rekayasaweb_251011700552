<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProdukResource;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori_id');
        $stokTersedia = $request->boolean('stok_tersedia', false);
        $perPage = min(max((int) $request->query('per_page', 10), 1), 50);

        $query = Produk::query()->with('kategori');

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($kategoriId !== null && $kategoriId !== '' && ctype_digit((string) $kategoriId)) {
            $query->where('kategori_id', (int) $kategoriId);
        }

        if ($stokTersedia) {
            $query->where('stok', '>', 0);
        }

        $paginator = $query->latest()->paginate($perPage)->appends($request->query());

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil.',
            'data'    => [
                'items' => ProdukResource::collection($paginator->items()),
                'meta'  => [
                    'current_page' => $paginator->currentPage(),
                    'per_page'     => $paginator->perPage(),
                    'total'        => $paginator->total(),
                    'last_page'    => $paginator->lastPage(),
                ],
            ],
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $produk = Produk::with('kategori')->find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data'    => new ProdukResource($produk),
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga'       => ['required', 'integer', 'min:100'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'foto_produk' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_produk')) {
            $file = $request->file('foto_produk');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $namaUnik = 'produk_' . now()->format('YmdHis') . '_' . Str::uuid() . '.' . $ext;
            $fotoPath = $file->storeAs('produk', $namaUnik, 'public');
        }

        $produk = Produk::create([
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'slug'        => Str::slug($validated['nama_produk']) . '-' . Str::lower(Str::random(6)),
            'harga'       => $validated['harga'],
            'stok'        => $validated['stok'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'foto_produk' => $fotoPath,
        ]);

        $produk->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => new ProdukResource($produk),
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $produk = Produk::find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $validated = $request->validate([
            'kategori_id' => ['sometimes', 'required', 'integer', 'exists:kategori,id'],
            'nama_produk' => ['sometimes', 'required', 'string', 'max:150'],
            'harga'       => ['sometimes', 'required', 'integer', 'min:100'],
            'stok'        => ['sometimes', 'required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'foto_produk' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if (isset($validated['nama_produk']) && $validated['nama_produk'] !== $produk->nama_produk) {
            $validated['slug'] = Str::slug($validated['nama_produk']) . '-' . Str::lower(Str::random(6));
        }

        if ($request->hasFile('foto_produk')) {
            $file = $request->file('foto_produk');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $namaUnik = 'produk_' . now()->format('YmdHis') . '_' . Str::uuid() . '.' . $ext;
            $fotoBaru = $file->storeAs('produk', $namaUnik, 'public');

            if ($produk->foto_produk && Storage::disk('public')->exists($produk->foto_produk)) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $validated['foto_produk'] = $fotoBaru;
        }

        $produk->update($validated);
        $produk->load('kategori');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data'    => new ProdukResource($produk),
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $produk = Produk::find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        if (method_exists($produk, 'detailPesanan') && $produk->detailPesanan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat pesanan.',
                'data'    => null,
            ], 422);
        }

        $fotoLama = $produk->foto_produk;
        $produk->delete();

        if ($fotoLama && Storage::disk('public')->exists($fotoLama)) {
            Storage::disk('public')->delete($fotoLama);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus.',
            'data'    => ['deleted_id' => $id],
        ], 200);
    }

    /**
     * Aturan bisnis: Menambah stok produk secara atomik dan mencatat jumlah penambahan.
     */
    public function restock(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $produk = Produk::find($id);

        if (! $produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
                'data'    => null,
            ], 404);
        }

        $stokSebelumnya = (int) $produk->stok;
        $tambahan = (int) $validated['jumlah'];

        DB::transaction(function () use ($produk, $tambahan) {
            $produk->increment('stok', $tambahan);
        });

        $produk->refresh()->load('kategori');

        return response()->json([
            'success' => true,
            'message' => "Stok produk berhasil ditambah sebanyak {$tambahan} unit.",
            'data'    => [
                'stok_sebelumnya' => $stokSebelumnya,
                'ditambahkan'     => $tambahan,
                'stok_sekarang'   => (int) $produk->stok,
                'produk'          => new ProdukResource($produk),
            ],
        ], 200);
    }
}