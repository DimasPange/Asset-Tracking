<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang', 150);
            $table->string('merk', 100)->nullable();
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat']);
            $table->enum('status', ['tersedia', 'dipinjam', 'perawatan']);
            $table->string('lokasi', 150)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('qr_code', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
