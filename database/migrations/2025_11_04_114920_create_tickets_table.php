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
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // UUID foreign keys
            $table->uuid('created_by')->index();  // adds a normal index
            $table->uuid('customer_package_id')->index();
            $table->uuid('assigned_to')->nullable()->index();

            $table->foreign('customer_package_id')->references('id')->on('customer_packages')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('assigned_to')->references('id')->on('users')->onDelete('set null');

            $table->string('ticket_number')->unique();
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed', 'archive'])->default('open');
            $table->text('description');
            $table->enum('severity', ['low', 'medium', 'high'])->default('medium');
            $table->string('evidence')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
