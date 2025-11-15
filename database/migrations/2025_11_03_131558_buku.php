<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel buku.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->bigIncrements('id'); 
            $table->string('kode_buku')->unique();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->year('tahun_terbit');
            $table->integer('stok')->default(0);
            $table->string('kategori')->nullable(); 
            $table->string('rak')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Undo migrasi (hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
