<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * CONSOLIDATED FROM 7 MIGRATIONS:
     * - 2024_01_01_000007_create_alerts_table.php (base)
     * - 2026_01_24_084043_add_missing_fields_to_alerts_table.php
     * - 2026_01_24_084745_update_alert_types_enum.php
     * - 2026_01_24_085034_add_type_column_to_alerts_table.php
     * - 2026_01_24_085158_update_alert_severity_enum.php
     * - 2026_01_24_104410_add_acknowledged_virtual_column_to_alerts.php
     * 
     * FINAL SCHEMA: String types for flexibility, no enums
     */
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            
            // Alert Classification
            $table->string('alert_type');  // FINAL: flexible string, not enum
            $table->string('severity');    // FINAL: flexible string, not enum
            
            // Alert Content
            $table->string('title');
            $table->text('message');
            $table->string('action_url')->nullable();  // CONSOLIDATED
            
            // Related Entity (polymorphic)
            $table->string('related_type')->nullable();  // CONSOLIDATED
            $table->unsignedBigInteger('related_id')->nullable();  // CONSOLIDATED
            
            // Metadata
            $table->json('metadata')->nullable();
            
            // Acknowledgment
            $table->timestamp('acknowledged_at')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_read')->default(false);
            
            // Expiration
            $table->timestamp('expires_at')->nullable();
            
            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index('tenant_id');
            $table->index('client_id');
            $table->index('alert_type');
            $table->index('severity');
            $table->index('is_read');
            $table->index(['related_type', 'related_id']);
        });
        
        // SQLite 3.31+ Virtual Columns (for backward compatibility)
        // These mirror existing columns for legacy code support
        try {
            DB::statement('ALTER TABLE alerts ADD COLUMN type TEXT GENERATED ALWAYS AS (alert_type) VIRTUAL');
            DB::statement('ALTER TABLE alerts ADD COLUMN acknowledged INTEGER GENERATED ALWAYS AS (is_read) VIRTUAL');
        } catch (\Exception $e) {
            // Fallback for older SQLite or MySQL (which doesn't need virtual columns)
            // Skip silently
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
