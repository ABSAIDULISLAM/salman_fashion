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
        Schema::create('budget_costs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->unsigned();
            $table->unsignedBigInteger('party_id')->unsigned();
            $table->decimal('order_quantity', 10, 2)->default(0);
            $table->decimal('avg_regular_price', 10, 2)->default(0);
            $table->decimal('lc', 10, 2)->default(0);
            $table->decimal('total_fab_quantity', 10, 2)->default(0);
            $table->decimal('total_fab_consumption', 10, 2)->default(0);
            $table->decimal('total_fab_demand', 10, 2)->default(0);
           
            $table->decimal('total_job_quantity', 10, 2)->default(0);
            $table->decimal('total_job_consumption', 10, 2)->default(0);
            $table->decimal('total_job_demand', 10, 2)->default(0);

            $table->decimal('total_trim_quantity', 10, 2)->default(0);
            $table->decimal('total_trim_consumption', 10, 2)->default(0);
            $table->decimal('total_trim_demand', 10, 2)->default(0);
             $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->unsignedBigInteger('user_id')->unsigned();
            $table->foreign('party_id')->references('id')->on('parties')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_costs');
    }
};
