<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProjectParty extends Model
{
    protected $table = 'b0936_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'owner_name', 'due_on', 'money_amount'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2'];
}
