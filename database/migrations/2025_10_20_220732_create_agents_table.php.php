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
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->string('zoho_agent_id')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('department', ['it', 'consultant', 'support']);
            $table->boolean('is_available')->default(true);
            $table->integer('current_ticket_count')->default(0);
            $table->integer('max_ticket_capacity')->default(3);
            $table->timestamps();

            // Add index for performance on filters and dashboards
            $table->index(['department', 'is_available', 'current_ticket_count']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
