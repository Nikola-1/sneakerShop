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
        Schema::create('sneakers_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sneaker_id')->constrained('sneakers');
            $table->foreignId('size_id')->constrained('sizes');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sneakers_sizes');
    }
};
