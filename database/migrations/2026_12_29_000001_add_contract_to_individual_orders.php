<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 4 — contract confirmation milestone lives on the order
        Schema::table('insurance_orders', function (Blueprint $t) {
            $t->string('contract_version', 20)->nullable();
            $t->timestamp('contract_accepted_at')->nullable();
            $t->unsignedBigInteger('contract_price')->nullable();   // the price the customer accepted (rials)
        });

        // Set when the Central Bank confirmed that the Sheba belongs to the insured's national ID
        Schema::table('insurance_order_insureds', function (Blueprint $t) {
            $t->timestamp('sheba_verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('insurance_order_insureds', fn (Blueprint $t) => $t->dropColumn('sheba_verified_at'));
        Schema::table('insurance_orders', fn (Blueprint $t) => $t->dropColumn(['contract_version', 'contract_accepted_at', 'contract_price']));
    }
};
