<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // hapus kolom lama yang tidak dipakai lagi
            $table->dropColumn([
                'nama',
                'kode_produk',
                'harga_diskon',
                'stok',
                'deskripsi',
                'gambar',
                'status',
            ]);

            // tambah kolom baru
            $table->unsignedBigInteger('kategori')->nullable()->after('harga');
            $table->unsignedBigInteger('kategori_id')->nullable()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'kategori_id']);
        });
    }
};