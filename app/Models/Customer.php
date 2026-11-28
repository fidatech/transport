<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'customer_code', 'name', 'address','whatsapp', 'type', 'agent_type'
    ];

    public function agenttype(){
        return $this->belongsTo(AgentType::class, 'agent_type');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'customer_id');
    }

    public function containerItems()
    {
        return $this->hasMany(ContainerItem::class, 'customer_id');
    }
}
