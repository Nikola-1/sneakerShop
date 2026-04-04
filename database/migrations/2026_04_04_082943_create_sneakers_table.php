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
        Schema::create('sneakers', function (Blueprint $table) {
            $table->id();
            $table->string('Name', 50);
            $table->string('image', 150);

            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('price_id')->constrained('prices');
            $table->foreignId('category_id')->constrained('categories');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sneakers');
    }
};
