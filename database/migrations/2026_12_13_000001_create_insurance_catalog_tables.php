<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insurance_plans', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 40)->unique();
            $t->string('name', 100);
            $t->string('badge', 30)->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('insurance_coverages', function (Blueprint $t) {
            $t->id();
            $t->text('title');
            $t->string('short_title', 60)->nullable();      // short title for the plan card
            $t->boolean('is_highlight')->default(false);    // show on the plan card
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('insurance_coverage_plan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plan_id')->constrained('insurance_plans')->cascadeOnDelete();
            $t->foreignId('coverage_id')->constrained('insurance_coverages')->cascadeOnDelete();
            $t->unsignedBigInteger('amount')->default(0);   // rials; 0 = not covered
            $t->timestamps();
            $t->unique(['plan_id', 'coverage_id']);
        });

        Schema::create('insurance_rates', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plan_id')->constrained('insurance_plans')->cascadeOnDelete();
            $t->string('age_group', 10);                    // 0-18 | 19-50 | 51-65
            $t->unsignedTinyInteger('franchise');           // franchise (deductible) percent
            $t->unsignedBigInteger('premium')->default(0);  // annual premium (rials)
            $t->timestamps();
            $t->unique(['plan_id', 'age_group', 'franchise']);
        });

        Schema::create('insurance_settings', function (Blueprint $t) {
            $t->string('key', 60)->primary();
            $t->string('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_settings');
        Schema::dropIfExists('insurance_rates');
        Schema::dropIfExists('insurance_coverage_plan');
        Schema::dropIfExists('insurance_coverages');
        Schema::dropIfExists('insurance_plans');
    }
};
