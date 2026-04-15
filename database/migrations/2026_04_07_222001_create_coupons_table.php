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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_name');
            $table->string('code');
            $table->tinyInteger('coupon_type');
            $table->tinyInteger('shipping');
            $table->decimal('value',15, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active');
            
            $table->text('image')->nullable();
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
        Schema::dropIfExists('coupons');
    }
};
