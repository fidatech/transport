<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionHistory extends Model
{
    use HasFactory;
    protected $table = 'transaction_histories';
    protected $fillable = ['customer_id','currency_id','item','qty','item_weight','weight','description','item_price','total_price','paid','balance','date'];

    public function currency(){
        return $this->belongsTo(Currency::class);
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }


    public function containerItem()
    {
        return $this->belongsTo(ContainerItem::class, 'customer_id');
    }
}
