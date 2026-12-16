<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id();
                $table->string('kode_pesanan', 40);
                $table->unsignedBigInteger('pelanggan_id');
                $table->unsignedBigInteger('total_harga');
                $table->enum('status', ['pending', 'dibayar', 'diproses', 'selesai', 'dibatalkan'])
                    ->default('pending');
                $table->text('catatan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};