<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@tokolokal.id'],
            [
                'name' => 'Admin TokoLokal',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $userPelanggan = User::updateOrCreate(
            ['email' => 'pelanggan@tokolokal.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'pelanggan',
            ]
        );

        Pelanggan::updateOrCreate(
            ['user_id' => $userPelanggan->id],
            [
                'nama_lengkap' => 'Budi Santoso',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Melati No. 12, Jakarta',
            ]
        );

        $makanan = Kategori::updateOrCreate(
            ['slug' => 'makanan-ringan'],
            [
                'nama_kategori' => 'Makanan Ringan',
                'deskripsi' => 'Produk camilan dan kuliner UMKM lokal',
            ]
        );

        Produk::updateOrCreate(
            ['slug' => 'keripik-tempe-original'],
            [
                'kategori_id' => $makanan->id,
                'nama_produk' => 'Keripik Tempe Original',
                'deskripsi' => 'Keripik tempe renyah khas UMKM',
                'harga' => 15000,
                'stok' => 25,
                'foto_produk' => 'produk/sample.png',
            ]
        );
    }
}