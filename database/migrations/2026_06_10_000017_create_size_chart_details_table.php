<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('size_chart_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('size_chart_id');
            $table->string('size');
            $table->decimal('measurement', 8, 2);
            $table->string('unit')->default('cm');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            $table->foreign('size_chart_id')->references('id')->on('size_charts')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('size_chart_details');
    }
};
