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
        Schema::create('banner_promo_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('banner_promo_id');
            $table->unsignedBigInteger('category_id');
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
        Schema::dropIfExists('banner_promo_categories');
    }
};
