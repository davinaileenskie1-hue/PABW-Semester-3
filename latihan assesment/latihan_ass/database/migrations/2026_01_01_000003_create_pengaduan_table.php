<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pengaduan = modul kedua yang berelasi dengan fasilitas & users.
     */
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fasilitas_id')->constrained('fasilitas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->date('tanggal_pengaduan');
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_pengaduan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
