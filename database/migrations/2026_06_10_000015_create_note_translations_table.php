<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('note_id');
            $table->string('lang', 10)->default('en');
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->timestamps();
            $table->foreign('note_id')->references('id')->on('notes')->onDelete('cascade');
            $table->unique(['note_id', 'lang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_translations');
    }
};
