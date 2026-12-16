<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TokoLokalQualityTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role = 'admin'): User
    {
        return User::create([
            'name'     => ucfirst($role) . ' TokoLokal',
            'email'    => $role . '_' . Str::lower(Str::random(5)) . '@tokolokal.test',
            'password' => Hash::make('password123'),
            'role'     => $role,
        ]);
    }

    private function buatKategori(string $nama = 'Makanan Ringan'): Kategori
    {
        return Kategori::create([
            'nama_kategori' => $nama,
            'slug'          => Str::slug($nama) . '-' . Str::lower(Str::random(4)),
        ]);
    }

    public function test_login_berhasil_dan_gagal_dengan_password_salah(): void
    {
        $user = $this->buatUser('admin');

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'password123',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($user);

        $this->post('/logout');

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'salah-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_otorisasi_role_membatasi_akses_admin_pada_web_dan_api(): void
    {
        $pelanggan = $this->buatUser('pelanggan');
        $admin = $this->buatUser('admin');

        $this->actingAs($pelanggan)
            ->get('/produk')
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get('/produk')
            ->assertStatus(200);

        Sanctum::actingAs($pelanggan);
        $this->getJson('/api/v1/produk')
            ->assertStatus(403);
    }

    public function test_crud_produk_berjalan_sesuai_alur(): void
    {
        Storage::fake('public');
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori('Minuman');

        $this->actingAs($admin)
            ->post('/produk', [
                'kategori_id' => $kategori->id,
                'nama_produk' => 'Es Kopi Susu Gula Aren',
                'harga'       => 18000,
                'stok'        => 12,
                'deskripsi'   => 'Segar dingin',
                'foto_produk' => UploadedFile::fake()->image('kopi.jpg', 600, 600),
            ])
            ->assertRedirect(route('produk.index'));

        $produk = Produk::where('nama_produk', 'Es Kopi Susu Gula Aren')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('produk.update', $produk), [
                'kategori_id' => $kategori->id,
                'nama_produk' => 'Es Kopi Susu Aren Spesial',
                'harga'       => 20000,
                'stok'        => 15,
                'deskripsi'   => 'Updated',
            ])
            ->assertRedirect(route('produk.index'));

        $this->assertDatabaseHas('produk', [
            'id'          => $produk->id,
            'nama_produk' => 'Es Kopi Susu Aren Spesial',
            'harga'       => 20000,
        ]);

        $this->actingAs($admin)
            ->delete(route('produk.destroy', $produk))
            ->assertRedirect(route('produk.index'));

        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
    }

    public function test_endpoint_api_produk_mengembalikan_format_json_dan_validasi_422(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori('Camilan');

        Produk::create([
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Makaroni Pedas',
            'slug'        => 'makaroni-pedas-' . Str::lower(Str::random(5)),
            'harga'       => 10000,
            'stok'        => 8,
            'deskripsi'   => 'Pedas gurih',
        ]);

        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/produk?q=Makaroni')
            ->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['items', 'meta'],
            ])
            ->assertJsonPath('success', true);

        $this->postJson('/api/v1/produk', [
            'nama_produk' => '',
            'harga'       => 50,
            'stok'        => -2,
        ])->assertStatus(422)
          ->assertJsonPath('success', false);
    }

    public function test_aturan_bisnis_restock_menambah_stok_dan_menolak_jumlah_tidak_valid(): void
    {
        $admin = $this->buatUser('admin');
        $kategori = $this->buatKategori('Kue Kering');

        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Nastar Klasik',
            'slug'        => 'nastar-klasik-' . Str::lower(Str::random(5)),
            'harga'       => 45000,
            'stok'        => 10,
            'deskripsi'   => 'Toples 500g',
        ]);

        Sanctum::actingAs($admin);

        $this->postJson("/api/v1/produk/{$produk->id}/restock", ['jumlah' => 25])
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.stok_sebelumnya', 10)
            ->assertJsonPath('data.ditambahkan', 25)
            ->assertJsonPath('data.stok_sekarang', 35);

        $this->postJson("/api/v1/produk/{$produk->id}/restock", ['jumlah' => 0])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }
}