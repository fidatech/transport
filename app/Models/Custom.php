<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Custom extends Model
{
    use HasFactory;
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'custom_en',
       'custom_pa',
       'custom_da',
    ];
}
