<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaycareManagerRecord extends Model
{
    protected $table = 'b0865_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'finished', 'opened_on', 'quantity_count'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'finished' => 'boolean', 'opened_on' => 'date'];
}
