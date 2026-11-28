<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifyParty extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'phone',
        'fax',
        'postal_code',
        'ntn',
        'national_id',
    ];
}
