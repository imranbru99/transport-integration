<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportIntegrationCash extends Model
{
    protected $table = 'b0488_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'tax_amount', 'reference_code', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
