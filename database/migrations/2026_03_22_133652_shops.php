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
        Schema::create('Shops',function (Blueprint $table){
            $table->id();
            $table->string('address');
            $table->string('starting_time');
            $table->string('ending_time');
            $table->string('image');
            $table->decimal('latitude',10,6);
            $table->decimal('longitude',10,6);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Shops');
    }
};
