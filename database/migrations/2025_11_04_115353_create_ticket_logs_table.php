<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ticket_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('processed_by')->nullable()->index();  // adds a normal index
            $table->uuid('ticket_id')->index();

            $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
            $table->foreign('processed_by')->references('id')->on('users')->onDelete('cascade');

            $table->text('comment')->nullable();
            $table->enum('last_status', ['open', 'in_progress', 'resolved', 'closed', 'archive'])->nullable();
            $table->enum('new_status', ['open', 'in_progress', 'resolved', 'closed', 'archive']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_logs');
    }
};
