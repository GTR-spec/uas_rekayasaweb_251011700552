<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kategori_id')
                    ->constrained('kategori')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
                $table->string('nama_produk', 150);
                $table->string('slug', 180)->unique();
                $table->unsignedBigInteger('harga');
                $table->unsignedInteger('stok')->default(0);
                $table->text('deskripsi')->nullable();
                $table->string('foto_produk')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};