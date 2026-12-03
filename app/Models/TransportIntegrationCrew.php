<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportIntegrationCrew extends Model
{
    protected $table = 'b0488_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'overtime_ok', 'crew_note', 'emergency_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
