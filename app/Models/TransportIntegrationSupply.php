<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportIntegrationSupply extends Model
{
    protected $table = 'b0488_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'preferred', 'contact_name', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
