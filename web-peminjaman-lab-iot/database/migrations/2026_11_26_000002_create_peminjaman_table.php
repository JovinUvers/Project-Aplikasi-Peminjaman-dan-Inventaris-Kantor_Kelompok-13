<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel peminjaman.
 * Alur status: menunggu → dipinjam → dikembalikan
 *              menunggu → ditolak
 *              menunggu → dibatalkan (oleh karyawan sendiri)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('pengguna')->restrictOnDelete();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->string('keperluan', 255);
            $table->date('tanggal_pinjam');
            $table->date('rencana_kembali');
            $table->string('status', 20)->default('menunggu')->index();
            $table->string('catatan_admin', 255)->nullable();   // alasan ditolak / catatan pengembalian
            $table->foreignId('diproses_oleh')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->dateTime('disetujui_pada')->nullable();
            $table->dateTime('dikembalikan_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
