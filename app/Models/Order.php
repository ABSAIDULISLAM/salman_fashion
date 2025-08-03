<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'meta' => 'array',
        'invoice_details' => 'array',
    ];

    public function party (): BelongsTo
    {
        return $this->belongsTo(Party::class,'party_id');
    }

    public function merchandiser (): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orderDetails (): HasMany
    {
        return $this->hasMany(OrderDetails::class);
    }

    public function booking (): HasOne
    {
        return $this->hasOne(Booking::class);
    }

    public function costing (): HasOne
    {
        return $this->hasOne(Costing::class);
    }
    public function bank (): BelongsTo
    {
        return $this->belongsTo(Bank::class,'bank_id');
    }
    public function sample(): HasOne
    {
        return $this->HasOne(Sample::class);
    }
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class,'order_id');
    }

    public function productions(): HasMany
    {
        return $this->hasMany(Production::class,'order_id');
    }

    public function jobs(){
        return $this->hasMany(Job::class);
    }
    public function fabrics(){
        return $this->hasMany(Fabrics::class);
    }

    public function trim(){
        return $this->hasMany(Trim::class);
    }

    public function measurements (): HasMany
    {
        return $this->hasMany(measurement::class, 'order_id');
    }
    public function budgets (): HasMany
    {
        return $this->hasMany(BudgetCost::class, 'order_id');
    }


}
