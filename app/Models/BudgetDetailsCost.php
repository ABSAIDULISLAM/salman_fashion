<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetDetailsCost extends Model
{
    use HasFactory;
    protected $guarded = [];

// protected $fillable = [
//     'order_id',
//     'budget_cost_id',
//     'fab_id',
//     'fab_size_consumtion',
//     'fab_size_demand',
//     'total_sfab_consumption',
//     'fab_quantity',
//     'job_id',
//     'job_size_consumtion',
//     'job_size_demand',
//     'total_sjob_consumption',
//     'job_quantity',
//     'trim_id',
//     'trim_size_consumtion',
//     'trim_size_demand',
//     'total_strim_consumption',
//     'trim_quantity',
// ];


    public function budgetCost()
    {
        return $this->belongsTo(BudgetCost::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    public function fabric(){
        return $this->belongsTo(Fabrics::class,'fab_id');
    }

    public function job()
    {
        return $this->belongsTo(Job::class,'job_id');
    }
    public function trim(){
        return $this->belongsTo(Trim::class,'trim_id');
    }

    public function job_size(){
        return $this->belongsTo(Job_size::class,'job_size_id')->with('orderDetails');
    }
    public function fab_size(){
        return $this->belongsTo(FabricSize::class,'fab_size_id')->with('orderDetails');
    }
    public function trim_size(){
        return $this->belongsTo(TrimSize::class,'trim_size_id')->with('orderDetails');
    }
}
