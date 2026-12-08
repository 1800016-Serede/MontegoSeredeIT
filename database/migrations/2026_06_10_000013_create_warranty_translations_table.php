<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranty_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('warranty_id');
            $table->string('lang', 10)->default('en');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->foreign('warranty_id')->references('id')->on('warranties')->onDelete('cascade');
            $table->unique(['warranty_id', 'lang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_translations');
    }
};
