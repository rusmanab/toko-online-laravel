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
            $table->string('product_name');
            $table->text('image')->nullable();
            $table->text('image_thumb')->nullable();
            $table->string('slug')->unique();
            $table->string('sku')->nullable();

            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('brand_id');

            $table->text('description')->nullable();

            $table->decimal('price', 15, 2); 
            $table->integer('qty');

            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->decimal('rating', 3, 2)->default(0); 
            $table->integer('viewed')->default(0);

            $table->tinyInteger('status')->default(1);
            // Index & Relasi
            $table->index('category_id');
            $table->index('brand_id');

            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->unsignedBigInteger('edited_by_id')->nullable();
            $table->unsignedBigInteger('deleted_by_id')->nullable();
            $table->softDeletes();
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
