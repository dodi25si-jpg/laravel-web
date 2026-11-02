<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel PESANAN (CRUD ke-1, dikerjakan dengan QUERY BUILDER).
 * Berelasi ke customers (siapa yang pesan) dan products (apa yang dipesan).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('order_id');
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('quantity');
            $table->decimal('total_price', 12, 2);
            $table->string('status', 20)->default('Pending');
            $table->date('order_date');
            $table->timestamps();

            $table->foreign('customer_id')
                  ->references('customer_id')->on('customers')
                  ->restrictOnDelete();

            $table->foreign('product_id')
                  ->references('product_id')->on('products')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
