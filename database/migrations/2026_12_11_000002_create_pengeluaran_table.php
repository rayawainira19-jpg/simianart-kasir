<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->constrained('pengguna');
            $table->dateTime('waktu_pengeluaran');
            $table->string('kategori', 100);
            $table->string('uraian', 255);
            $table->decimal('nominal', 12, 2);
            $table->enum('sumber_dana', ['kas', 'rekening']);
            $table->string('metode_pembayaran', 50)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->index('waktu_pengeluaran');
            $table->index('sumber_dana');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
    }
};
