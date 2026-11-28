<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Money in (a receipt: credit on the account of the party) or money out (a payment: debit on
 * the account of the party), with a customer, an agent or an employee.
 */
class Voucher extends Model
{
    public const KINDS = ['receipt' => 'Receipt', 'payment' => 'Payment'];

    public const PARTIES = ['customer' => 'Customer', 'agent' => 'Agent', 'employee' => 'Employee'];

    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2', 'exchange_rate' => 'decimal:6', 'party_rate' => 'decimal:6', 'party_amount' => 'decimal:2', 'base_amount' => 'decimal:2',
        'date' => 'date:Y-m-d', 'cancelled_at' => 'datetime',
    ];

    public function moneyAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'money_account_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function partyCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'party_currency_id');
    }

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function party(): ?Model
    {
        return self::partyOf($this->party_type, (int) $this->party_id);
    }

    public static function partyOf(string $type, int $id): ?Model
    {
        return match ($type) {
            'customer' => Customer::find($id),
            'agent' => Agent::find($id),
            'employee' => Employee::find($id),
            default => null,
        };
    }

    public function partyLabel(): string
    {
        $party = $this->party();

        return __(self::PARTIES[$this->party_type] ?? $this->party_type).': '.($party ? trim(($party->code ?? '').' '.$party->name) : '#'.$this->party_id);
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }
}
