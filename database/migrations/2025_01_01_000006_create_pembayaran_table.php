<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanan');
            $table->foreignId('id_pengguna')->constrained('pengguna');
            $table->decimal('nominal', 12, 2);
            $table->enum('metode', ['tunai', 'transfer', 'qris']);
            $table->datetime('waktu_bayar');
            $table->string('catatan', 255)->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();
            $table->index('waktu_bayar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
