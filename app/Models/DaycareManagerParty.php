<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaycareManagerParty extends Model
{
    protected $table = 'b0865_party';

    protected $fillable = ['account_name', 'contact_name', 'window_start', 'external_ref', 'source_name', 'sequence_no'];

    protected $casts = ['window_start' => 'datetime'];
}
