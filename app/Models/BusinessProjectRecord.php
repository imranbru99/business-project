<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProjectRecord extends Model
{
    protected $table = 'b0936_record';

    protected $fillable = ['job_code', 'client_name', 'job_state', 'opened_on', 'money_amount', 'external_ref'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
