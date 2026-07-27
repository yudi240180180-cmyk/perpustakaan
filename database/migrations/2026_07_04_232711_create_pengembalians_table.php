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
    Schema::create('pengembalians', function (Blueprint $table) {
        $table->id('id_pengembalian');
        $table->foreignId('id_peminjaman')->constrained('peminjamans', 'id_peminjaman')->cascadeOnDelete();
        $table->date('tanggal_pengembalian');
        $table->integer('jumlah_denda')->default(0);
        $table->timestamps();
    });
}
};
