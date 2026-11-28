<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Container extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'container_number',
        'container_type',
        'agent',
        'size',
        'b_l',
        'port',
        'ship_line',
        'free_time',
        'shipping_date',
        'loading_date',
        'document',
        'description',
        'status',
        'payment_status',
        'warehouse_id',
        'currency_id',
        'consignee_id',
        'notify_party_id'
    ];

    public function _port(){
        return $this->belongsTo(Port::class, 'port');
    }
    public function _agent(){
        return $this->belongsTo(Customer::class, 'agent');
    }
    public function warehouse(){
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function currency(){
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function consign(){
        return $this->belongsTo(Consignee::class, 'consignee_id');
    }
    public function party(){
        return $this->belongsTo(NotifyParty::class, 'notify_party_id');
    }
    
    public function containerItems()
    {
        return $this->hasMany(ContainerItem::class, 'container_id');
    }
}
