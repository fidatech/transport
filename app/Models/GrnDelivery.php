<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One hand-over at the warehouse against a GRN. */
class GrnDelivery extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected $casts = ['date' => 'date:Y-m-d'];

    public function grn(): BelongsTo
    {
        return $this->belongsTo(Grn::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(GrnDeliveryLine::class);
    }

    public function deliverer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivered_by');
    }
}
