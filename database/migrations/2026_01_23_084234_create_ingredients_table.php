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
        Schema::create('ingredients', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->enum('unit', ['g','ml','pcs']);
    $table->decimal('current_stock', 12, 3)->default(0);
    $table->decimal('threshold_level', 12, 3)->default(0);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
