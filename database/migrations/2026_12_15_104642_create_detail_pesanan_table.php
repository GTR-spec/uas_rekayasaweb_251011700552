<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('pesanan_id');
                $table->unsignedBigInteger('produk_id');
                $table->unsignedInteger('qty');
                $table->unsignedBigInteger('harga_satuan');
                $table->unsignedBigInteger('subtotal');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};