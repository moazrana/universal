<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();

            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->decimal('price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('PKR');

            $table->integer('stock_quantity')->default(0);
            $table->enum('stock_status', ['in_stock', 'out_of_stock', 'on_backorder', 'made_to_order'])->default('in_stock');
            $table->boolean('manage_stock')->default(true);
            $table->string('unit')->nullable();

            // Chemical/lab fields (spec §6.6)
            $table->string('cas_number')->nullable();
            $table->string('chemical_formula')->nullable();
            $table->string('purity_grade')->nullable();
            $table->string('hazard_class')->nullable();
            $table->boolean('is_restricted')->default(false);
            $table->boolean('requires_end_use_declaration')->default(false);
            $table->string('msds_file')->nullable();

            $table->json('specifications')->nullable();

            $table->unsignedInteger('weight_grams')->nullable();
            $table->unsignedInteger('length_mm')->nullable();
            $table->unsignedInteger('width_mm')->nullable();
            $table->unsignedInteger('height_mm')->nullable();

            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('canonical_url')->nullable();

            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->fullText(['name', 'short_description', 'description', 'sku', 'cas_number'], 'products_search_fulltext');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
