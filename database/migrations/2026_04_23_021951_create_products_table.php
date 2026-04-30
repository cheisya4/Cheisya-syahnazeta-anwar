<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // primary key
            $table->string('name'); // nama produk
            $table->text('description'); // deskripsi
            $table->string('image'); // link gambar (sekarang akan berisi nama file lokal)
            $table->integer('price'); // harga
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Rollback migration
     */
    public function down(): void
    {
        // Tambahkan ini agar tidak error saat refresh/rollback
        Schema::disableForeignKeyConstraints();
        
        Schema::dropIfExists('products');
        
        Schema::enableForeignKeyConstraints();
    }
};