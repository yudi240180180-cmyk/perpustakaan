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
        Schema::table('peminjamans', function (Blueprint $table) {
            // Tambah kolom approval_status untuk tracking persetujuan peminjaman
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            // Tambah kolom untuk menyimpan alasan penolakan (opsional)
            $table->text('rejection_reason')->nullable()->after('approval_status');
            // Tambah kolom untuk menyimpan siapa yang mengkonfirmasi
            $table->foreignId('approved_by')->nullable()->constrained('users', 'id')->nullOnDelete()->after('rejection_reason');
            // Tambah timestamp untuk kapan approval dilakukan
            $table->timestamp('approved_at')->nullable()->after('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['approval_status', 'rejection_reason', 'approved_by', 'approved_at']);
        });
    }
};
