<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel fasilitas = modul utama aplikasi CampusCare.
     */
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('lokasi');
            $table->enum('kategori', [
                'Gedung',
                'Ruang Kelas',
                'Laboratorium',
                'Perpustakaan',
                'Olahraga',
                'Utilitas',
                'Lainnya',
            ])->default('Lainnya');
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->index(['kategori', 'kondisi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
