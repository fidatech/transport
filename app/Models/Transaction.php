<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['saraf_id','currency_id','type','description','date','amount'];

    public function currency(){
        return $this->belongsTo(Currency::class);
    }

    public function saraf(){
        return $this->belongsTo(Customer::class,'saraf_id');
    }
}
