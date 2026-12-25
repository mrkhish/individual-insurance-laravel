<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insurance_orders', function (Blueprint $t) {
            $t->id();
            $t->string('tracking_code', 16)->unique();
            $t->string('mobile', 11)->index();                 // OTP-verified mobile (order owner)
            $t->string('status', 24)->default('draft')->index(); // draft | health_passed | ineligible | ...
            // Step 1 — selections
            $t->string('plan_slug', 40);
            $t->string('age_group', 8);
            $t->unsignedTinyInteger('franchise');
            $t->boolean('has_base_insurance')->default(true);
            $t->string('base_insurer', 80)->nullable();
            $t->text('guardian_sheba')->nullable();            // encrypted (insured under 18)
            $t->string('discount_code_claimed', 20)->nullable();
            $t->boolean('discount_verified')->default(false);
            // Price (rials) — only set when computed from the server-side catalog
            $t->unsignedBigInteger('premium_full')->nullable();
            $t->unsignedBigInteger('premium_final')->nullable();
            $t->boolean('price_verified')->default(false);
            $t->timestamp('health_passed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('insurance_order_insureds', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained('insurance_orders')->cascadeOnDelete();
            $t->text('nin');                                   // encrypted
            $t->char('nin_hash', 64)->index();                 // HMAC, used for lookups
            $t->text('first_name');
            $t->text('last_name');
            $t->text('father_name')->nullable();
            $t->string('birth_date', 8);                       // Jalali YYYYMMDD
            $t->string('gender', 4);                           // مرد (male) | زن (female)
            $t->string('marital', 10);
            $t->unsignedSmallInteger('height_cm');
            $t->unsignedSmallInteger('weight_kg');
            $t->decimal('bmi', 4, 1);
            $t->string('contact_mobile', 11);
            $t->string('province', 40);
            $t->text('address');
            $t->text('sheba');
            $t->timestamps();
        });

        Schema::create('insurance_order_health', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained('insurance_orders')->cascadeOnDelete();
            $t->text('answers');                               // encrypted: {g1:'0',...}
            $t->boolean('passed');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_order_health');
        Schema::dropIfExists('insurance_order_insureds');
        Schema::dropIfExists('insurance_orders');
    }
};
