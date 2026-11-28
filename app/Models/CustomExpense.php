<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomExpense extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $table = 'custom_expense';
    protected $fillable = [
        'container_id',
        'agent',
        'custom',
        'frieght',
        'currency_id',
        'exchange_rate',
        'amount',
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }
    public function _custom(){
        return $this->belongsTo(Custom::class, 'custom');
    }
    public function _agent(){
        return $this->belongsTo(Customer::class, 'agent');
    }
}
