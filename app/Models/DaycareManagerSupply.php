<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaycareManagerSupply extends Model
{
    protected $table = 'b0865_supply';

    protected $fillable = ['warehouse_name', 'last_cost', 'lead_days', 'preferred', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
