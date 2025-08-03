<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingPurchaseDetails extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(Party::class, 'supplier_id');
    }

    public function fabric()
    {
        return $this->belongsTo(Fabrics::class, 'item_id','id');
    }
    public function job()
    {
        return $this->belongsTo(Job::class, 'item_id','id');
    }
    public function trim()
    {
        return $this->belongsTo(Trim::class, 'item_id','id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function budgetmarketerexpense()
    {
            return $this->hasMany(BudgetTargetExpense::class, 'budget_targeter_id', 'id');
    }

}
