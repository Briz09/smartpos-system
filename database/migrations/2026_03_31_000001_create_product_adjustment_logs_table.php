<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_adjustment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('adjustment_type', 50);
            $table->integer('qty');
            $table->integer('old_stock');
            $table->integer('new_stock');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'created_at']);
            $table->index(['adjustment_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_adjustment_logs');
    }
};