# TokoLokal — Aplikasi Katalog & Transaksi UMKM Lokal

**TokoLokal** adalah aplikasi web e-commerce dan manajemen katalog produk lokal berbasis **Laravel** dengan autentikasi **Laravel Breeze**, antarmuka **Blade & Tailwind CSS (tema teal)**, manajemen berkas gambar di `Storage` disk `public`, serta **RESTful API (`/api/v1`)** yang diamankan menggunakan **Laravel Sanctum**.

## Daftar Fitur Utama

### Aplikasi Web (Blade & Breeze)
- **Autentikasi & Multi-Role:** Registrasi, login, dan logout pengguna dengan pemisahan hak akses peran `admin` dan `pelanggan`.
- **Manajemen Kategori & Produk (CRUD):** Tambah, ubah, lihat detail, dan hapus data kategori serta produk lengkap dengan pencarian/filter dan *pagination*.
- **Manajemen Foto Produk (`Storage`):** Unggah gambar produk ke disk `public` dengan penamaan unik (`Str::slug` + timestamp + `uuid`) serta penghapusan otomatis berkas lama saat pembaruan atau penghapusan data.
- **Alur Transaksi & Riwayat Pesanan:** Pelanggan dapat melakukan pemesanan/checkout dengan validasi stok dan pencatatan riwayat pesanan, sementara admin mengelola data katalog dan status transaksi.
- **Dashboard API Interaktif:** Halaman dashboard admin untuk menguji dan memantau data API secara asinkron (`fetch`) dengan penanganan status *loading* dan *error*.

### RESTful API (`/api/v1`)
- `POST /api/v1/login` — Autentikasi kredensial dan penerbitan Bearer token Sanctum.
- `GET /api/v1/produk` — Daftar produk dengan dukungan parameter pencarian/filter dan *pagination*.
- `GET /api/v1/produk/{id}` — Detail produk berdasarkan ID.
- `POST /api/v1/produk` — Tambah produk baru (khusus `admin` + token Sanctum).
- `PUT|PATCH /api/v1/produk/{id}` — Perbarui data produk (khusus `admin` + token Sanctum).
- `DELETE /api/v1/produk/{id}` — Hapus produk dan berkas terkait (khusus `admin` + token Sanctum).
- `POST /api/v1/produk/{id}/restock` — Penambahan stok produk (khusus `admin` + token Sanctum).

## Langkah Instalasi Lokal

1. **Clone repositori**
   ```bash
   git clone (https://github.com/GTR-spec/uas_rekayasaweb_251011700552)
   cd uas_rekayasaweb_251011700552
