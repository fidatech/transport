<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;
    protected $fillable = ['customer_id','title', 'date','total','currency_id','customer_name','phone'];

    /**
     * Get the quotation items for the quotation.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    /**
     * Get the quotation items for the quotation.
     */
    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }
}
