<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportIntegrationRecord extends Model
{
    protected $table = 'b0488_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'opened_on', 'condition_note', 'renewal_on'];

    protected $casts = ['delivered' => 'boolean', 'opened_on' => 'date', 'renewal_on' => 'date'];
}
