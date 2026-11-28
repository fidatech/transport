<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An agent abroad or at the border: loads containers, pays customs and transport for the
 * company. What he pays is owed to him (credit) until the company pays him back (debit).
 */
class Agent extends Model
{
    use Audited;

    public const KINDS = ['loading' => 'Loading agent', 'transport' => 'Transport company', 'customs' => 'Customs agent', 'clearing' => 'Clearing agent', 'border' => 'Border agent', 'other' => 'Other'];

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function label(): string
    {
        return trim($this->code.' '.$this->name.($this->city ? ' · '.$this->city : ''));
    }

    public function auditLabel(): string
    {
        return $this->code.' '.$this->name;
    }
}
