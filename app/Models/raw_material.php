<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class raw_material extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(rm_category::class, 'category_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function cons_units()
    {
        return $this->belongsTo(Unit::class, 'cons_unit');
    }
}
