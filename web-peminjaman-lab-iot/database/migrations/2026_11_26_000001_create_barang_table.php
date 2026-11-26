<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel barang — inventaris alat tulis / perlengkapan kantor.
 * Jumlah tersedia tidak disimpan: dihitung dari stok dikurangi yang sedang dipinjam.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();      // misal: ATK-001
            $table->string('nama', 100);
            $table->string('kategori', 50);
            $table->unsignedInteger('stok');           // jumlah yang dimiliki kantor
            $table->string('satuan', 20)->default('buah');
            $table->string('lokasi', 100)->nullable(); // misal: Lemari ATK lt. 1
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
