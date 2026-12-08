<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('brand_translations')) {
            Schema::create('brand_translations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('brand_id');
                $table->string('lang', 10)->default('en');
                $table->string('name');
                $table->text('description')->nullable();
                $table->string('meta_title')->nullable();
                $table->string('meta_description')->nullable();
                $table->timestamps();
                $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
                $table->unique(['brand_id', 'lang']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_translations');
    }
};
