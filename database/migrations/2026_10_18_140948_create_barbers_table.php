<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('barbers')) {
            Schema::create('barbers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
                $table->string('name', 100);
                $table->string('phone', 20)->nullable();
                $table->enum('status', ['active', 'inactive', 'cuti'])->default('active');
                $table->timestamps();
            });

            Schema::table('users', function (Blueprint $table) {
                $table->foreign('barber_id')->references('id')->on('barbers')->nullOnDelete()->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['barber_id']);
            });
        }
        Schema::dropIfExists('barbers');
    }
};
