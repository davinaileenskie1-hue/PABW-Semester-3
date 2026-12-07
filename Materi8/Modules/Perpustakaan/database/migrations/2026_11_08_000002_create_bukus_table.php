<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel buku pada modul Perpustakaan.
     */
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('kode_buku', 20)->unique();
            $table->string('judul', 150);
            $table->string('penulis', 100);
            $table->string('kategori', 50);
            $table->integer('stok');
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel buku jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
