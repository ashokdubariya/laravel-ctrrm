<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * CONSOLIDATED FROM:
     * - 2024_01_01_000005_create_interactions_table.php (base)
     * - 2026_01_24_065433_add_type_to_interactions_table.php
     * 
     */
    public function up(): void
    {
        Schema::create('interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');  // CONSOLIDATED
            $table->foreignId('logged_by')->constrained('users')->onDelete('restrict');
            
            // Interaction Details
            $table->enum('type', [
                'call',
                'email',
                'meeting',
                'support_ticket',
                'chat',
                'other'
            ])->default('email');  // FINAL: consolidated naming
            $table->timestamp('interaction_date');
            $table->integer('duration_minutes')->nullable();
            $table->text('summary')->nullable();
            $table->json('participants')->nullable();
            
            // Quality Metrics
            $table->decimal('response_time_hours', 8, 2)->nullable();
            $table->enum('sentiment', ['positive', 'neutral', 'negative', 'mixed'])->default('neutral');
            $table->boolean('follow_up_required')->default(false);
            
            // Relationships
            $table->foreignId('commitment_id')->nullable()->constrained()->onDelete('set null');
            
            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index('tenant_id');
            $table->index('client_id');
            $table->index('user_id');
            $table->index('interaction_date');
            $table->index('sentiment');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interactions');
    }
};
