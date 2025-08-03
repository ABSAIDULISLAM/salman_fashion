<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetCost extends Model
{
    use HasFactory;
    protected $guarded=[];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function details()
    {
        return $this->hasMany(BudgetDetailsCost::class, 'budget_cost_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_user','id');
    }

}
