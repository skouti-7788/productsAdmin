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
            $table->string('name_product', 255);
            $table->text('code_product');
            $table->decimal('price_product', 8, 2);
            $table->text('quantity_product');
            $table->text('category_product');
            $table->string('image_product', 255);
            $table->string('file_product', 255);
            $table->string('status_product', 255)->default('active','inactive');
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
