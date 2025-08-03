<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trim extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    public function trim_size()
    {
        return $this->hasMany(TrimSize::class);
    }
    public function orderDetails()
    {
        return $this->belongsTo(OrderDetails::class, 'order_detail_id');
    }

    public function accessory()
    {
        return $this->belongsTo(Accessory::class, 'name'); // 'name' is storing the accessory ID
    }
}
