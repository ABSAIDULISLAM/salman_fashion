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
        Schema::create('budget_details_costs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->unsigned();
            $table->unsignedBigInteger('budget_cost_id')->unsigned();
            $table->unsignedBigInteger('fab_id')->nullable();
            $table->unsignedBigInteger('fab_size_id')->nullable();
            $table->decimal('fab_size_consumtion', 10, 2)->nullable();
            $table->decimal('fab_size_demand', 10, 2)->nullable();
            $table->decimal('total_sfab_consumption', 10, 2)->default(0);
            $table->decimal('fab_quantity', 10, 2)->nullable();

            $table->unsignedBigInteger('job_size_id')->nullable();
            $table->decimal('job_size_consumtion', 10, 2)->nullable();
            $table->decimal('job_size_demand', 10, 2)->nullable();
            $table->unsignedBigInteger('job_id')->nullable();
         $table->decimal('total_sjob_consumption', 10, 2)->default(0);
            $table->decimal('job_quantity', 10, 2)->nullable();

            $table->unsignedBigInteger('trim_id')->nullable();
            $table->unsignedBigInteger('trim_size_id')->nullable();
            $table->decimal('trim_size_consumtion', 10, 2)->nullable();
            $table->decimal('trim_size_demand', 10, 2)->nullable();
            $table->decimal('total_strim_consumption', 10, 2)->default(0);
            $table->decimal('trim_quantity', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_details_costs');
    }
};
