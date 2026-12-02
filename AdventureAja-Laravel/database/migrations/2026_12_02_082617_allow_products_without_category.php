<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->unsignedBigInteger('category_id')->nullable()->change();
            $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $categoryId = DB::table('categories')->value('id');

        if ($categoryId === null && DB::table('products')->whereNull('category_id')->exists()) {
            $categoryId = DB::table('categories')->insertGetId([
                'name' => 'Lainnya',
                'description' => 'Kategori otomatis untuk produk tanpa kategori.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if ($categoryId !== null) {
            DB::table('products')->whereNull('category_id')->update(['category_id' => $categoryId]);
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropForeign(['category_id']);
            $table->unsignedBigInteger('category_id')->nullable(false)->change();
            $table->foreign('category_id')->references('id')->on('categories')->restrictOnDelete();
        });
    }
};
