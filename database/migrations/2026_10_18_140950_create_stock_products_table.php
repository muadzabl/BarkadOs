<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('stock_products')) {
            Schema::create('stock_products', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('category', 80)->default('Umum');
                $table->string('unit', 20)->default('pcs');
                $table->integer('stock_qty')->default(0);
                $table->integer('min_stock')->default(5);
                $table->decimal('buy_price', 12, 2)->default(0);
                $table->decimal('sell_price', 12, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_products');
    }
};
