<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProjectDiary extends Model
{
    protected $table = 'b0936_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'follow_up_on', 'witness_name', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
