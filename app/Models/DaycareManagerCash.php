<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaycareManagerCash extends Model
{
    protected $table = 'b0865_cash';

    protected $fillable = ['reference_code', 'late_fee', 'approved_flag', 'money_note', 'due_on', 'paid_amount'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
