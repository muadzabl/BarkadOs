<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->string('transaction_code', 50)->unique();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('discount_amount', 12, 2)->default(0);
                $table->decimal('total_amount', 12, 2)->default(0);
                $table->enum('payment_method', ['cash', 'qris', 'transfer', 'debit'])->default('cash');
                $table->string('notes')->nullable();
                $table->foreignId('cashier_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
                $table->timestamps();

                $table->index('created_at', 'idx_transactions_created_at');
                $table->index('payment_method', 'idx_transactions_payment');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
