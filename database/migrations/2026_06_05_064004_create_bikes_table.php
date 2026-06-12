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
    Schema::create('bikes', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('brand');
        $table->decimal('price', 12, 2);
        $table->string('engine');
        $table->string('top_speed');
        $table->integer('rating')->default(5);
        $table->string('image')->nullable();
        $table->string('alt')->nullable();
        $table->text('description')->nullable();
        $table->boolean('is_featured')->default(false);
        $table->boolean('is_showcase')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bikes');
    }
};
