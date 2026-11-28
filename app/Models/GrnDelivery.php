<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A DN (delivery note): one hand-over at the warehouse against a GRN. The warehouse manager makes
 * it when the goods leave; the receiver signs it and the driver carries it. A GRN may have many DNs
 * (carton by carton on several days) or one (all at once).
 */
class GrnDelivery extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected $casts = ['date' => 'date:Y-m-d', 'cancelled_at' => 'datetime'];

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

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('cancelled_at');
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }

    public function cartons(): int
    {
        return (int) $this->lines->sum('cartons');
    }

    public function label(): string
    {
        return $this->number ?: 'DN #'.$this->id;
    }

    public function auditLabel(): string
    {
        return $this->label();
    }
}
