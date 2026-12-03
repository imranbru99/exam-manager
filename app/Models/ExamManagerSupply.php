<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamManagerSupply extends Model
{
    protected $table = 'b0346_supply';

    protected $fillable = ['tax_number', 'pack_qty', 'last_cost', 'lead_days', 'min_order', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
