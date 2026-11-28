<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'description',
        'currency_id',
        'credit',
        'debit',
        'status',
        'operation_type',
        'table_name',
        'table_id',
        'code',
        'date'
    ];

    public function _customer(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function _currency(){
        return $this->belongsTo(Currency::class,'currency_id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function container() {
        return $this->belongsTo(Container::class, 'container_id');
    }
}
