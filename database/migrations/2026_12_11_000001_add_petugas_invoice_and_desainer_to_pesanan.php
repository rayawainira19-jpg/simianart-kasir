<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->foreignId('id_petugas_invoice')->nullable()->after('id_pengguna')->constrained('pengguna')->nullOnDelete();
            $table->foreignId('id_desainer')->nullable()->after('id_petugas_invoice')->constrained('pengguna')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_petugas_invoice');
            $table->dropConstrainedForeignId('id_desainer');
        });
    }
};
