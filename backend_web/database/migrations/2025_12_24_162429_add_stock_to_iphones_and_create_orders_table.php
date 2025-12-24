<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Tambah kolom STOK di tabel iphones
        Schema::table('iphones', function (Blueprint $table) {
            $table->integer('stock')->default(10)->after('price'); // Default stok 10
        });

        // 2. Buat tabel ORDERS (Relasi User & Iphone)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Relasi ke tabel iphones
            $table->foreignId('iphone_id')->constrained('iphones')->onDelete('cascade');

            $table->integer('quantity')->default(1);
            $table->string('total_price'); // Harga saat beli
            $table->string('status')->default('success');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
        Schema::table('iphones', function (Blueprint $table) {
            $table->dropColumn('stock');
        });
    }
};
