<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContainerExpense extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $table = 'container_expenses';
    protected $fillable = [
        'container_id',
        'customer_id',
        'description',
        'expense_amount',
        'currency_id',
        'exchange_rate',
        'exchange_currency',
        'exchange_amount',
        'expense_type',
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }
    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    public function container(){
        return $this->belongsTo(Container::class, 'container_id');
    }
}
