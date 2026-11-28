<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherExpense extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $table = 'other_expense';
    protected $fillable = ['container_id',
        'description',
        'expense_amount',
        'currency_id',
        'exchange_rate',
        'amount',
        'company_id',
        'agent',
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function agentName(){
        return $this->belongsTo(Customer::class, 'agent');
    }
}
