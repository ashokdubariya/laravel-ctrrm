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
     * - 2024_01_01_000004_create_commitments_table.php (base)
     * - 2026_01_24_065433_add_priority_to_commitments_table.php
     * - 2026_01_24_110904_add_feature_to_commitment_types.php
     */
    public function up(): void
    {
        Schema::create('commitments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('owner_id')->constrained('users')->onDelete('restrict');
            
            // Commitment Details
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');  // CONSOLIDATED
            $table->enum('commitment_type', [
                'delivery',
                'support',
                'meeting',
                'documentation',
                'review',
                'feature',  // CONSOLIDATED from patch
                'custom'
            ])->default('delivery');
            
            // Scheduling
            $table->date('due_date');
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('completed_by')->nullable()->constrained('users')->onDelete('set null');  // CONSOLIDATED
            
            // Status & Impact
            $table->enum('status', [
                'pending',
                'in_progress',
                'completed_on_time',
                'completed_late',
                'missed',
                'cancelled'
            ])->default('pending');
            $table->enum('impact_level', ['low', 'medium', 'high'])->default('medium');
            $table->integer('delay_days')->default(0);
            
            // Additional Data
            $table->json('tags')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            
            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index('tenant_id');
            $table->index('client_id');
            $table->index('owner_id');
            $table->index('status');
            $table->index('due_date');
            $table->index('impact_level');
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commitments');
    }
};
