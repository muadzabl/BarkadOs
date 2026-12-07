<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('queue')) {
            Schema::create('queue', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('queue_number');
                $table->string('customer_name', 100)->default('Pelanggan');
                $table->foreignId('barber_id')->nullable()->constrained('barbers')->nullOnDelete()->cascadeOnUpdate();
                $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete()->cascadeOnUpdate();
                $table->string('service_note')->nullable();
                $table->enum('status', ['waiting', 'serving', 'done', 'skipped'])->default('waiting');
                $table->unsignedInteger('call_event_id')->default(0);
                $table->timestamps();

                $table->index(['status', 'created_at'], 'idx_queue_status_created');
                $table->index('call_event_id', 'idx_queue_call_event');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('queue');
    }
};
