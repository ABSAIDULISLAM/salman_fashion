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
        Schema::create('budget_merketer_targets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('budget_coast_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('status')->nullable();
            $table->string('total_fabric_demand')->nullable();
            $table->decimal('total_fabric_qty')->nullable();
            $table->decimal('total_fabric_price')->nullable();
            $table->decimal('total_fabric_discount')->nullable();
            $table->decimal('total_fabric_total')->nullable();
            $table->decimal('total_job_demand')->nullable();
            $table->decimal('total_job_qty')->nullable();
            $table->decimal('total_job_price')->nullable();
            $table->decimal('total_job_discount')->nullable();
            $table->decimal('total_job_total')->nullable();
            $table->decimal('total_trim_demand')->nullable();
            $table->decimal('total_trim_qty')->nullable();
            $table->decimal('total_trim_price')->nullable();
            $table->decimal('total_trim_discount')->nullable();
            $table->decimal('total_trim_total')->nullable();

            $table->json('expenses')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_merketer_targets');
    }
};
