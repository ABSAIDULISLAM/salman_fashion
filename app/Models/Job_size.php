<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job_size extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function job()
    {
        return $this->belongsTo(Job::class);
    }
    public function orderDetails(){
        return $this->belongsTo(OrderDetails::class,'order_detail_id');
    }
}
