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
        Schema::create('inventory_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
    $table->enum('movement_type', ['IN','OUT','ADJUST']);
    $table->decimal('qty', 12, 3);
    $table->enum('reference_type', ['SALE','STOCKIN','ADJUSTMENT']);
    $table->unsignedBigInteger('reference_id')->nullable();
    $table->string('remarks')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
