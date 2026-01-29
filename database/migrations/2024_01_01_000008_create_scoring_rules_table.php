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
     * - 2024_01_01_000008_create_scoring_rules_table.php (base)
     * - 2026_01_26_032901_add_factor_name_to_scoring_rules_table.php
     */
    public function up(): void
    {
        Schema::create('scoring_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('rule_name');
            $table->string('factor_key', 100);
            $table->string('factor_name', 100)->nullable();  // CONSOLIDATED: Human-readable factor name
            $table->integer('weight')->default(20);
            $table->json('thresholds')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('tenant_id');
            $table->index('factor_key');
            $table->index('factor_name');  // CONSOLIDATED
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scoring_rules');
    }
};
