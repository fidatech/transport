<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'expense_category',
        'description',
        'amount_afn',
        'currency_id',
        'exchange_rate',
        'amount_usd',
        'company_id'
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function category(){
        return $this->belongsTo(ExpenseCategory::class, 'expense_category');
    }
}
