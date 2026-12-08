<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generic_ticket_scans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('generic_ticket_id');
            $table->foreign('generic_ticket_id')->references('id')->on('generic_tickets')->onDelete('cascade');

            $table->timestamp('scanned_at')->useCurrent();
            $table->string('scanned_by')->nullable(); // staff name or device ID
            $table->string('location')->nullable(); // gate name, optional

            $table->timestamps();

            $table->index(['generic_ticket_id', 'scanned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generic_ticket_scans');
    }
};
