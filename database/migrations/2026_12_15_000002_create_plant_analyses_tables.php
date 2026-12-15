<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plant_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('researcher_name');
            $table->string('common_name');
            $table->string('scientific_name')->nullable();
            $table->string('category')->index();
            $table->string('origin_region')->nullable();
            $table->date('research_date')->index();
            $table->string('care_difficulty')->default('sedang');
            $table->string('shipping_resilience')->default('medium');

            // Pricing & Margin Intelligence
            $table->unsignedInteger('exchange_rate_idr')->default(16000);
            $table->unsignedBigInteger('local_price_min_idr');
            $table->unsignedBigInteger('local_price_max_idr');
            $table->decimal('global_price_min_usd', 10, 2);
            $table->decimal('global_price_max_usd', 10, 2);
            $table->unsignedBigInteger('estimated_logistics_idr')->default(120000);
            $table->decimal('estimated_margin_pct', 6, 2)->default(0);
            $table->bigInteger('estimated_net_profit_idr')->default(0);

            // Market & Trend Signals
            $table->string('primary_marketplace')->default('Etsy');
            $table->string('global_listing_url', 500)->nullable();
            $table->string('local_supplier_url', 500)->nullable();
            $table->unsignedTinyInteger('google_trends_score')->default(50);
            $table->string('trend_direction')->default('growing');
            $table->unsignedInteger('monthly_search_volume')->default(0);
            $table->string('keyword_competition')->default('medium');
            $table->string('local_stock_status')->default('moderate');

            // Computed Intelligence & Workflow
            $table->unsignedTinyInteger('viability_score')->default(0)->index();
            $table->string('recommendation')->default('watchlist')->index();
            $table->string('workflow_status')->default('reviewed')->index();
            $table->boolean('is_watchlisted')->default(false)->index();

            // Structured Notes & Evidence Media
            $table->text('competitive_advantage')->nullable();
            $table->text('risk_notes')->nullable();
            $table->text('summary_analysis');
            $table->string('specimen_photo_path')->nullable();
            $table->string('trend_chart_photo_path')->nullable();
            $table->string('marketplace_proof_photo_path')->nullable();
            $table->json('export_checklist')->nullable();

            $table->timestamps();
        });

        Schema::create('analysis_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plant_analysis_id')->constrained('plant_analyses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name');
            $table->string('note_type')->default('review');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_notes');
        Schema::dropIfExists('plant_analyses');
    }
};
