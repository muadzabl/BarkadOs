<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transaction_details')) {
            Schema::create('transaction_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaction_id')->constrained('transactions')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreignId('service_id')->constrained('services')->restrictOnDelete()->cascadeOnUpdate();
                $table->foreignId('barber_id')->constrained('barbers')->restrictOnDelete()->cascadeOnUpdate();
                $table->decimal('service_price', 12, 2)->default(0);
                $table->decimal('barber_commission_amount', 12, 2)->default(0);
                $table->timestamps();

                $table->index(['barber_id', 'created_at'], 'idx_details_barber_created');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_details');
    }
};
