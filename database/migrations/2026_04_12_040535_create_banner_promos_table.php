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
        Schema::create('banner_promos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->text('link_target')->nullable();
            $table->text('desc')->nullable();
            $table->boolean('is_active')->default(1);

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
        Schema::dropIfExists('banner_promos');
    }
};
