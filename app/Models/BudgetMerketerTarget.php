<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetMerketerTarget extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function budgetmarketertargetdetails()
    {
        return $this->hasMany(BudgetMerketerTargetDetails::class, 'budget_merketer_targets_id', 'id');
    }
    public function budgetmarketerexpense()
    {
        return $this->hasMany(BudgetTargetExpense::class, 'budget_targeter_id', 'id');
    }
}
