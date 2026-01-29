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
     * - 2024_01_01_000003_create_clients_table.php (base)
     * - 2026_01_24_065357_add_missing_columns_to_clients_table.php
     * - 2026_01_24_082926_add_email_and_tier_to_clients_table.php
     * - 2026_01_27_094214_cleanup_duplicate_client_fields.php (removed duplicates)
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            
            // Basic Information
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('email');  // FINAL: primary contact email
            $table->string('primary_contact_name')->nullable();
            $table->string('primary_contact_phone', 50)->nullable();
            $table->enum('tier', ['bronze', 'silver', 'gold', 'platinum'])->default('bronze');  // CONSOLIDATED
            
            // Relationship Management
            $table->foreignId('owner_id')->constrained('users')->onDelete('restrict');
            $table->enum('engagement_type', ['retainer', 'project', 'support', 'consulting', 'custom'])->default('project');
            $table->date('relationship_start_date');
            $table->decimal('contract_value', 12, 2)->nullable();
            $table->string('industry', 100)->nullable();
            
            // Status & Health
            $table->enum('status', ['active', 'paused', 'at_risk', 'churned', 'won_back'])->default('active');
            $table->integer('health_score')->default(100);  // Historical/base score
            $table->integer('current_health_score')->default(75);  // CONSOLIDATED: Real-time calculated score
            
            // Interaction Tracking
            $table->timestamp('last_interaction_at')->nullable();  // FINAL: use timestamp not date
            
            // Additional Data
            $table->text('notes')->nullable();
            
            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index('tenant_id');
            $table->index('owner_id');
            $table->index('status');
            $table->index('health_score');
            $table->index('current_health_score');
            $table->index('engagement_type');
            $table->index('tier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
