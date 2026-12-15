<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('botanical_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('slug', 90)->unique();
            $table->string('typical_care', 60)->default('sedang');
            $table->string('shipping_note', 255)->nullable();
            $table->timestamps();
        });

        Schema::table('plant_analyses', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('user_id')
                ->constrained('botanical_categories')
                ->nullOnDelete();
        });

        Schema::create('sourcing_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plant_analysis_id')->constrained('plant_analyses')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('batch_code', 40)->unique();
            $table->string('supplier_name', 120);
            $table->unsignedInteger('target_qty')->default(10);
            $table->unsignedBigInteger('agreed_unit_cost_idr');
            $table->string('status', 30)->default('planned'); // planned, quarantine, ready_export, shipped
            $table->date('target_ship_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sourcing_batches');

        Schema::table('plant_analyses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('botanical_categories');
    }
};
