<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TokoLokalApiAndStorageTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin TokoLokal',
            'email' => 'admin@tokolokal.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    private function buatPelanggan(): User
    {
        return User::factory()->create([
            'name' => 'Pelanggan TokoLokal',
            'email' => 'pelanggan@tokolokal.id',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);
    }

    private function buatKategori(): Kategori
    {
        return Kategori::create([
            'nama_kategori' => 'Kuliner Lokal',
            'slug' => 'kuliner-lokal',
        ]);
    }

    public function test_login_api_mengembalikan_token_sanctum(): void
    {
        $this->buatAdmin();

        $response = $this->postJson('/api/v1/login', [
            'email' => 'admin@tokolokal.id',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['id', 'name', 'email', 'role'],
                ],
            ]);
    }

    public function test_akses_endpoint_produk_tanpa_token_ditolak_401(): void
    {
        $response = $this->getJson('/api/v1/produk');

        $response->assertStatus(401);
    }

    public function test_role_pelanggan_ditolak_403_pada_endpoint_admin_produk(): void
    {
        Sanctum::actingAs($this->buatPelanggan());

        $response = $this->getJson('/api/v1/produk');

        $response->assertStatus(403);
    }

    public function test_admin_dapat_membuat_produk_dengan_upload_foto_di_storage_public(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->buatAdmin());
        $kategori = $this->buatKategori();

        $file = UploadedFile::fake()->image('basreng-pedas.jpg', 800, 600);

        $response = $this->post('/api/v1/produk', [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Basreng Pedas Daun Jeruk',
            'deskripsi' => 'Camilan renyah khas UMKM lokal.',
            'harga' => 18000,
            'stok' => 25,
            'foto_produk' => $file,
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(201);

        $produk = Produk::where('nama_produk', 'Basreng Pedas Daun Jeruk')->first();
        $this->assertNotNull($produk);
        $this->assertNotNull($produk->foto_produk);
        Storage::disk('public')->assertExists($produk->foto_produk);
    }

    public function test_admin_dapat_menambah_stok_produk_melalui_endpoint_restock(): void
    {
        Sanctum::actingAs($this->buatAdmin());
        $kategori = $this->buatKategori();

        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Kopi Robusta Lokal',
            'slug' => 'kopi-robusta-lokal',
            'deskripsi' => 'Kopi sangrai fresh.',
            'harga' => 35000,
            'stok' => 10,
        ]);

        $response = $this->postJson("/api/v1/produk/{$produk->id}/restock", [
            'jumlah' => 15,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'stok' => 25,
        ]);
    }

    public function test_menghapus_produk_menghapus_berkas_foto_lama_dari_storage_public(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->buatAdmin());
        $kategori = $this->buatKategori();

        $pathFoto = UploadedFile::fake()->image('keripik-lama.png')
            ->storeAs('produk', 'keripik-lama-unik.png', 'public');

        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Keripik Tempe',
            'slug' => 'keripik-tempe',
            'deskripsi' => 'Gurih dan renyah.',
            'harga' => 14000,
            'stok' => 12,
            'foto_produk' => $pathFoto,
        ]);

        Storage::disk('public')->assertExists($pathFoto);

        $response = $this->deleteJson("/api/v1/produk/{$produk->id}");

        $response->assertStatus(200);
        Storage::disk('public')->assertMissing($pathFoto);
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
    }
}