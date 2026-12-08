<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');

            $table->string('name');                         // gate assistant's display name
            $table->string('token', 40)->unique();          // random token — used for revocation lookup
            $table->boolean('is_revoked')->default(false);
            $table->timestamp('expires_at');

            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();

            $table->index(['event_id', 'is_revoked']);
            $table->index('token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_links');
    }
};
