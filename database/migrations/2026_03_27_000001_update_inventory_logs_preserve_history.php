<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add ingredient_name backup column
        Schema::table('inventory_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('inventory_logs', 'ingredient_name')) {
                $table->string('ingredient_name')->nullable()->after('ingredient_id');
            }
        });

        // 2. Backfill existing logs with ingredient names
        DB::statement("
            UPDATE inventory_logs il
            LEFT JOIN ingredients i ON il.ingredient_id = i.id
            SET il.ingredient_name = i.name
            WHERE il.ingredient_name IS NULL
        ");

        // 3. Drop old foreign key, make ingredient_id nullable
        Schema::table('inventory_logs', function (Blueprint $table) {
            try {
                $table->dropForeign(['ingredient_id']);
            } catch (\Throwable $e) {
                // ignore if foreign key name differs or already removed
            }
        });

        DB::statement('ALTER TABLE inventory_logs MODIFY ingredient_id BIGINT UNSIGNED NULL');

        // 4. Re-add foreign key with nullOnDelete instead of cascadeOnDelete
        Schema::table('inventory_logs', function (Blueprint $table) {
            $table->foreign('ingredient_id')
                ->references('id')
                ->on('ingredients')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inventory_logs', function (Blueprint $table) {
            try {
                $table->dropForeign(['ingredient_id']);
            } catch (\Throwable $e) {
                // ignore
            }
        });

        DB::statement('ALTER TABLE inventory_logs MODIFY ingredient_id BIGINT UNSIGNED NOT NULL');

        Schema::table('inventory_logs', function (Blueprint $table) {
            $table->foreign('ingredient_id')
                ->references('id')
                ->on('ingredients')
                ->cascadeOnDelete();
        });

        Schema::table('inventory_logs', function (Blueprint $table) {
            if (Schema::hasColumn('inventory_logs', 'ingredient_name')) {
                $table->dropColumn('ingredient_name');
            }
        });
    }
};