<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders_ordered', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sneaker_id')->constrained('sneakers')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->integer('amount');
            $table->integer('size');
            $table->timestamps(6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders_ordered');
    }
};
