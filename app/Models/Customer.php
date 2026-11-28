<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A customer whose goods the company carries. His account: debit = he owes, credit = he paid. */
class Customer extends Model
{
    use Audited;

    protected $guarded = [];

    protected $casts = ['credit_limit' => 'decimal:2', 'is_active' => 'boolean'];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ContainerItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** "C-0012 Ahmad Khan (AK-KBL)" for pick lists. */
    public function label(): string
    {
        return trim($this->code.' '.$this->name.($this->mark ? ' ('.$this->mark.')' : ''));
    }

    public function auditLabel(): string
    {
        return $this->code.' '.$this->name;
    }
}
