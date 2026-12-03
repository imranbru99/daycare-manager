<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaycareManagerCrew extends Model
{
    protected $table = 'b0865_crew';

    protected $fillable = ['skill_name', 'overtime_ok', 'badge_code', 'crew_note', 'emergency_name', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
