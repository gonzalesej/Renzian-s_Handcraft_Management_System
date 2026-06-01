<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('product_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ProductID');
            $table->unsignedBigInteger('MaterialID');
            $table->integer('QuantityRequired')->default(1);
            $table->timestamps();

            $table->foreign('ProductID')->references('ProductID')->on('product')->onDelete('cascade');
            $table->foreign('MaterialID')->references('MaterialID')->on('materials')->onDelete('cascade');
            $table->unique(['ProductID', 'MaterialID']);
        });
    }

    public function down() {
        Schema::dropIfExists('product_materials');
    }
};