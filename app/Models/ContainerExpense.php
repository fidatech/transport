<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A cost of a container: customs, transport, agent allowance ... Paid from a cash, bank or
 * sarafi account, or by an agent with his own money (then the company owes the agent).
 */
class ContainerExpense extends Model
{
    public const PAYERS = ['account' => 'Paid by the company (cash, bank or sarafi)', 'agent' => 'Paid by an agent (the company owes him)'];

    protected $guarded = [];

    protected $casts = ['amount' => 'decimal:2', 'exchange_rate' => 'decimal:6', 'base_amount' => 'decimal:2', 'date' => 'date:Y-m-d', 'cancelled_at' => 'datetime'];

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AccountCategory::class, 'account_category_id');
    }

    public function paidAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'paid_account_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payerLabel(): string
    {
        return $this->paid_by === 'agent' ? __('Agent').': '.($this->agent?->name ?? '') : ($this->paidAccount?->label() ?? '');
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }
}
