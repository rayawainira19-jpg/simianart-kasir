<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('id_pelanggan')->constrained('pelanggan');
            $table->foreignId('id_pengguna')->constrained('pengguna');
            $table->datetime('waktu_pesan');
            $table->datetime('waktu_ambil');
            $table->enum('status_pengerjaan', ['baru', 'desain', 'cetak', 'siap', 'selesai', 'batal'])->default('baru');
            $table->enum('status_bayar', ['belum', 'dp', 'lunas'])->default('belum');
            $table->decimal('total', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diubah_pada')->nullable();
            $table->index('waktu_pesan');
            $table->index('waktu_ambil');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
