<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FabricSize extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function fabric()
    {
        return $this->belongsTo(Fabric::class);
    }
    public function orderDetails(){
        return $this->belongsTo(OrderDetails::class,'order_detail_id');
    }
}
