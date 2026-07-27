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
    Schema::create('anggotas', function (Blueprint $table) {
        $table->id('id_anggota');
        $table->string('nama_anggota');
$table->string('jenis_kelamin', 20);        $table->text('alamat');
        $table->string('no_telepon');
        $table->string('email')->unique();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}
};
