<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rincian_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pesanan')->constrained('pesanan');
            $table->foreignId('id_layanan')->constrained('layanan');
            $table->string('keterangan', 255)->nullable();
            $table->decimal('panjang_m', 8, 2)->nullable();
            $table->decimal('lebar_m', 8, 2)->nullable();
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('biaya_desain', 12, 2)->default(0);
            $table->integer('jumlah_revisi')->default(0);
            $table->decimal('subtotal', 12, 2);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();
            $table->index('id_pesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rincian_pesanan');
    }
};
