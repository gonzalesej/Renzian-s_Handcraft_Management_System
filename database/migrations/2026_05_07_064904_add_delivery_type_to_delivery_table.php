<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delivery', function (Blueprint $table) {
            $table->enum('delivery_type', ['pick-up', 'door-to-door'])->default('door-to-door');
        });
    }

    public function down(): void
    {
        Schema::table('delivery', function (Blueprint $table) {
            $table->dropColumn('delivery_type');
        });
    }
};