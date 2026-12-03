<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProjectCrew extends Model
{
    protected $table = 'b0936_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'review_on', 'badge_code', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
