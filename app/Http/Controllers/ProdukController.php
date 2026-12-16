<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategoriRaw = $request->query('kategori_id');
        $kategoriId = ($kategoriRaw !== null && $kategoriRaw !== '' && ctype_digit((string) $kategoriRaw))
            ? (int) $kategoriRaw
            : null;

        $produk = Produk::query()
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($kategoriId !== null, function ($query) use ($kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('produk.index', compact('produk', 'kategori', 'search', 'kategoriId'));
    }

    public function create(): View
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto_produk' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = $this->simpanFotoUnik($request->file('foto_produk'));

        Produk::create([
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'slug' => Str::slug($validated['nama_produk']) . '-' . Str::lower(Str::random(6)),
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto_produk' => $fotoPath,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk): View
    {
        $produk->load('kategori');

        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk): View
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto_produk' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $payload = [
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        if ($produk->nama_produk !== $validated['nama_produk']) {
            $payload['slug'] = Str::slug($validated['nama_produk']) . '-' . Str::lower(Str::random(6));
        }

        if ($request->hasFile('foto_produk')) {
            $fotoBaru = $this->simpanFotoUnik($request->file('foto_produk'));
            $fotoLama = $produk->foto_produk;
            $payload['foto_produk'] = $fotoBaru;

            $produk->update($payload);
            $this->hapusFotoJikaAda($fotoLama);

            return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
        }

        $produk->update($payload);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->detailPesanan()->exists()) {
            return redirect()
                ->route('produk.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat pesanan.');
        }

        $fotoLama = $produk->foto_produk;
        $produk->delete();
        $this->hapusFotoJikaAda($fotoLama);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function simpanFotoUnik($file): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $namaUnik = 'produk_' . now()->format('YmdHis') . '_' . Str::uuid() . '.' . $ext;

        return $file->storeAs('produk', $namaUnik, 'public');
    }

    private function hapusFotoJikaAda(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}