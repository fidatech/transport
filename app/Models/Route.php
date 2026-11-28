<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use HasFactory;
    protected $table = 'routes';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'route_from',
        'route_to',
        'company_id',
    ];
}
