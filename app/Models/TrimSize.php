<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrimSize extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function trim()
    {
        return $this->belongsTo(Trim::class);
    }
    public function accessory()
    {
        return $this->belongsTo(Accessory::class, "name");
    }

    public function orderDetails(){
        return $this->belongsTo(OrderDetails::class,'order_detail_id');
    }
}
