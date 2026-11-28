<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Money a dependent branch works with: lent by the main branch, or the representative's own. */
class BranchFunding extends Model
{
    protected $guarded = [];

    public const KINDS = ['loan' => 'Loan from the main branch', 'own' => "The representative's own money"];

    public const DIRECTIONS = ['increase' => 'Money put in', 'decrease' => 'Money taken back'];

    protected $casts = ['amount' => 'decimal:2', 'date' => 'date:Y-m-d', 'cancelled_at' => 'datetime'];

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }
}
