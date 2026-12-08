<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->unsignedBigInteger('category_id')->nullable();
                $table->unsignedBigInteger('brand_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('warranty_id')->nullable();
                $table->unsignedBigInteger('warranty_note_id')->nullable();
                $table->unsignedBigInteger('refund_note_id')->nullable();
                $table->unsignedBigInteger('shipping_note_id')->nullable();
                $table->text('description')->nullable();
                $table->string('short_description')->nullable();
                $table->string('sku')->unique();
                $table->decimal('price', 12, 2);
                $table->decimal('cost_price', 12, 2)->nullable();
                $table->decimal('discount_price', 12, 2)->nullable();
                $table->integer('discount_type')->default(0); // 0 = fixed, 1 = percentage
                $table->decimal('tax_rate', 5, 2)->default(0);
                $table->integer('stock')->default(0);
                $table->integer('review_count')->default(0);
                $table->decimal('rating', 3, 2)->default(0);
                $table->integer('sales_count')->default(0);
                $table->boolean('digital')->default(false);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_marketplace')->default(false);
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_flash_deal')->default(false);
                $table->boolean('is_best_seller')->default(false);
                $table->boolean('approved')->default(true);
                $table->boolean('published')->default(true);
                $table->string('thumbnail_img')->nullable();
                $table->string('meta_title')->nullable();
                $table->string('meta_description')->nullable();
                $table->string('meta_keywords')->nullable();
                $table->integer('sort_order')->default(0);
                $table->json('choice_attributes')->nullable();
                $table->softDeletes();
                $table->timestamps();
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
                $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
