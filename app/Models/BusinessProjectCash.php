<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProjectCash extends Model
{
    protected $table = 'b0936_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'tax_amount', 'money_state', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
