<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaycareManagerDiary extends Model
{
    protected $table = 'b0865_diary';

    protected $fillable = ['location_name', 'closed_flag', 'entry_body', 'attachment_ref', 'cost_impact', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
