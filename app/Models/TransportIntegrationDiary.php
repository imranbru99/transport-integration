<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportIntegrationDiary extends Model
{
    protected $table = 'b0488_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'minutes_spent', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date'];
}
