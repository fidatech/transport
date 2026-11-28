<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roznamcha extends Model
{
    use HasFactory;
    protected $fillable = ['date','receiving_currency','payment_currency','receiving_account','payment_account',
        'receiving_amount','payment_amount','receiving_details','payment_details'];
}
