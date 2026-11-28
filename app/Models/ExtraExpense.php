<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExtraExpense extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $table = 'extra_rent';
    protected $fillable = ['container_id',
        'description',
        'expense_amount',
        'currency_id',
        'exchange_rate',
        'amount',
        'company_id',
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}