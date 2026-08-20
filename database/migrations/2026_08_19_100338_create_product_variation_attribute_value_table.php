<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variation_attribute_value', function (Blueprint $table) {
            $table->unsignedBigInteger('product_variation_id');
            $table->unsignedBigInteger('product_attribute_value_id');

            $table->foreign('product_variation_id', 'pvav_variation_foreign')
                ->references('id')->on('product_variations')->cascadeOnDelete();
            $table->foreign('product_attribute_value_id', 'pvav_attribute_value_foreign')
                ->references('id')->on('product_attribute_values')->cascadeOnDelete();

            $table->primary(['product_variation_id', 'product_attribute_value_id'], 'variation_attribute_value_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variation_attribute_value');
    }
};
