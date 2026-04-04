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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('address', 50);
            $table->string('location', 50);
            $table->string('email', 50);
            $table->decimal('totalPrice', 15, 0);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps(6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
