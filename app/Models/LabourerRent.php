<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabourerRent extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_code',
        'description',
        'rent_amount',
        'currency_id',
        'paid_amount',
//        'company_id',
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}
