<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxBracket extends Model
{
    protected $guarded = [];

    protected $casts = ['effective_from' => 'date:Y-m-d'];
}
