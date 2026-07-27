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
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id('id_peminjaman');
        $table->foreignId('id_anggota')->constrained('anggotas', 'id_anggota')->cascadeOnDelete();
        $table->foreignId('id_buku')->constrained('bukus', 'id_buku')->cascadeOnDelete();
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali'); // batas waktu kembali
        $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
        $table->timestamps();
    });
}
};
