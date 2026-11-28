<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** What a customer, agent or employee owed, or was owed, when the company started using the system. */
class OpeningBalance extends Model
{
    public const SIDES = ['owes_us' => 'Owes the company (debit)', 'we_owe' => 'The company owes him (credit)'];

    protected $guarded = [];

    protected $casts = ['amount' => 'decimal:2', 'exchange_rate' => 'decimal:6', 'base_amount' => 'decimal:2', 'date' => 'date:Y-m-d', 'cancelled_at' => 'datetime'];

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

    public function partyLabel(): string
    {
        $party = Voucher::partyOf($this->party_type, (int) $this->party_id);

        return __(Voucher::PARTIES[$this->party_type] ?? $this->party_type).': '.($party ? trim(($party->code ?? '').' '.$party->name) : '#'.$this->party_id);
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }
}
