<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment', function (Blueprint $table) {
            $table->decimal('AmountDue', 10, 2)->default(0)->nullable()->after('Amount');
            $table->decimal('AmountPaid', 10, 2)->default(0)->nullable()->after('AmountDue');
            $table->decimal('AmountTendered', 10, 2)->default(0)->nullable()->after('AmountPaid');
        });

        // Use COALESCE so NULL Amount values become 0 instead of crashing
        DB::statement('UPDATE payment SET AmountDue = COALESCE(Amount, 0), AmountPaid = COALESCE(Amount, 0), AmountTendered = 0');
    }

    public function down(): void
    {
        Schema::table('payment', function (Blueprint $table) {
            $table->dropColumn(['AmountDue', 'AmountPaid', 'AmountTendered']);
        });
    }
};