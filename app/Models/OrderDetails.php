<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetails extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','style', 'color', 'item', 'shipment_date', 'qty', 'unit_price', 'total_price'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
    
    public function fabric():hasMany
    {
        return $this->hasMany(Fabric::class, 'order_detail_id');
    }
    public function fabric_size():hasMany
    {
        return $this->hasMany(FabricSize::class, 'order_detail_id');
    }
    public function jobs():hasMany
    {
        return $this->hasMany(Job::class, 'order_detail_id');
    }
    public function job_size():hasMany
    {
        return $this->hasMany(Job_size::class, 'order_detail_id');
    }
    public function trims():hasMany
    {
        return $this->hasMany(Trim::class, 'order_detail_id');
    }
    public function trim_size():hasMany
    {
        return $this->hasMany(TrimSize::class, 'order_detail_id');
    }
}
