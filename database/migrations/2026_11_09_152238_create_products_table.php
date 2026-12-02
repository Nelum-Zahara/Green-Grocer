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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->decimal('sale_price', 8, 2)->nullable();
            $table->string('unit_type')->default('kg'); // kg, g, bunch, piece, pack, litre
            $table->decimal('step_quantity', 6, 2)->default(1.00); // e.g., 0.25, 0.5, 1
            $table->decimal('min_quantity', 6, 2)->default(0.25);
            $table->decimal('stock_quantity', 8, 2)->default(100.00);
            $table->boolean('is_organic')->default(true);
            $table->string('organic_certification')->nullable(); // e.g. "USDA Certified Organic"
            $table->string('farm_origin')->nullable(); // e.g. "Green Valley Organic Farm"
            $table->date('harvest_date')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
