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
            // For customer digital payments (GCash/Bank Transfer)
            $table->string('ReferenceNumber', 100)->nullable()->after('ProofOfPayment');
        });

        // Update existing 'Pending' customer payments to 'Pending Verification'
        DB::statement("UPDATE payment SET PaymentStatus = 'Pending Verification' WHERE PaymentStatus = 'Pending' AND PaymentMethod IN ('GCash', 'Bank Transfer')");
    }

    public function down(): void
    {
        Schema::table('payment', function (Blueprint $table) {
            $table->dropColumn('ReferenceNumber');
        });
    }
};
