<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('delivery', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign('delivery_ibfk_1');
            
            // Add CustomerID column
            $table->unsignedBigInteger('CustomerID')->nullable()->after('DeliveryID');
            
            // Now make OrderID nullable
            $table->unsignedBigInteger('OrderID')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('delivery', function (Blueprint $table) {
            $table->dropColumn('CustomerID');
            $table->unsignedBigInteger('OrderID')->nullable(false)->change();
        });
    }
};