<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('marketing_purchase_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('marketing_purchase_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('design_number')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();
            $table->decimal('demand', 15, 2)->nullable(0);
            $table->integer('qty')->nullable(0);
            $table->decimal('rate', 15, 2)->nullable(0);
            $table->decimal('discount', 15, 2)->nullable(0);
            $table->decimal('total', 20, 2)->nullable(0);
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('payment_status')->default('Unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_purchase_details');
    }
};
