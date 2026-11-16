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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');// Relasi ke peminjam
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');// Relasi ke petugas penyetuju
            $table->string('kode_pinjam', 50)->unique();
            $table->date('tanggal_pengajuan');
            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status', ['diajukan', 'disetujui', 'dipinjam', 'dikembalikan', 'ditolak']);
            $table->text('keperluan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
