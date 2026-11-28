<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrnDeliveryLine extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    public function line(): BelongsTo
    {
        return $this->belongsTo(GrnLine::class, 'grn_line_id');
    }
}
