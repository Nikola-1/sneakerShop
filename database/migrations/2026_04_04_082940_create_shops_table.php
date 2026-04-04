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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('address', 50);
            $table->string('starting_time', 10);
            $table->string('ending_time', 10);
            $table->string('image', 100);
            $table->decimal('latitude', 10, 6);
            $table->decimal('longitude', 10, 6);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
