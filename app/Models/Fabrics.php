<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fabrics extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function order(){
        return $this->belongsTo(Order::class);
    }

    public function fabric_size(){
        return $this->hasMany(FabricSize::class,'fabric_id','id');
    }

    public function orderDetails(){
        return $this->belongsTo(OrderDetails::class,'order_detail_id');
    }
}
