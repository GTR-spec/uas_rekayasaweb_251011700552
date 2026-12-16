<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdukResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'kategori_id'  => $this->kategori_id,
            'kategori'     => $this->whenLoaded('kategori', fn () => [
                'id'            => $this->kategori->id,
                'nama_kategori' => $this->kategori->nama_kategori,
            ]),
            'nama_produk'  => $this->nama_produk,
            'slug'         => $this->slug,
            'harga'        => (int) $this->harga,
            'stok'         => (int) $this->stok,
            'status_stok'  => $this->stok > 0 ? 'tersedia' : 'habis',
            'deskripsi'    => $this->deskripsi,
            'foto_url'     => $this->foto_produk ? asset('storage/' . $this->foto_produk) : null,
            'created_at'   => $this->created_at?->toISOString(),
            'updated_at'   => $this->updated_at?->toISOString(),
        ];
    }
}