<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportIntegrationParty extends Model
{
    protected $table = 'b0488_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'priority_band', 'channel_name', 'window_end'];

    protected $casts = ['credit_ok' => 'boolean', 'window_end' => 'datetime'];
}
