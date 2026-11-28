<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $fillable = ['date', 'customer_id', 'description', 'amount','currency_id', 'code'];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    

}
