<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContainerItem extends Model
{
    use HasFactory;
    protected $table = 'container_items';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'customer_id',
        'description',
        'cortons',
        'quantity',
        'cbm',
        'weight',
        'price',
        'total_rent',
        'extra_rent',
        'currency_id',
        'container_id',
        'in_out',
        'status',
        'unloaded',
        'warehouse_id',
        'measure_type',
    ];

    // public function container(){
    //     return $this->belongsTo(Container::class, 'container_id');
    // }

    public function container()
    {
        return $this->belongsTo(Container::class, 'container_id');
    }
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function transactionHistories()
    {
        return $this->hasMany(TransactionHistory::class, 'customer_id', 'customer_id');
    }
}
