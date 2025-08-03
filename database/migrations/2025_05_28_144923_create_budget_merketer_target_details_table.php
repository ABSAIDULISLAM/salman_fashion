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
            Schema::create('budget_merketer_target_details', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('budget_merketer_targets_id')->nullable();
                $table->unsignedBigInteger('order_id')->nullable();
                $table->unsignedBigInteger('party_id')->nullable();
                $table->unsignedBigInteger('fabric_supplier_id')->nullable();
                $table->unsignedBigInteger('fabric_id')->nullable();
                $table->string('fabric_demand')->nullable();
                $table->string('fabric_qty')->nullable();
                $table->string('fabric_price')->nullable();
                $table->string('fabric_discount')->nullable();
                $table->string('fabric_total')->nullable();
                $table->unsignedBigInteger('job_supplier_id')->nullable();
                $table->unsignedBigInteger('job_id')->nullable();
                $table->string('job_demand')->nullable();
                $table->string('job_qty')->nullable();
                $table->string('job_price')->nullable();
                $table->string('job_discount')->nullable();
                $table->string('job_total')->nullable();
                $table->unsignedBigInteger('trim_supplier_id')->nullable();
                $table->unsignedBigInteger('trim_id')->nullable();
                $table->string('trim_demand')->nullable();
                $table->string('trim_qty')->nullable();
                $table->string('trim_price')->nullable();
                $table->string('trim_discount')->nullable();
                $table->string('trim_total')->nullable();
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_merketer_target_details');
    }
};
