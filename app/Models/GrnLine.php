<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrnLine extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    public function grn(): BelongsTo
    {
        return $this->belongsTo(Grn::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ContainerItem::class, 'container_item_id');
    }

    public function remaining(): int
    {
        return max(0, (int) $this->cartons - (int) $this->delivered);
    }
}
