<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A GRN (goods release note): the office lets a customer take goods out of a warehouse. The
 * customer pays the warehouse rent; the warehouse manager hands the goods over, all at once or
 * carton by carton; whatever is not taken stays in the warehouse until the office closes the GRN.
 */
class Grn extends Model
{
    public const STATUSES = ['issued' => 'Issued', 'partial' => 'Partly delivered', 'delivered' => 'Delivered', 'closed' => 'Closed', 'cancelled' => 'Cancelled'];

    public const TONES = ['issued' => 'warning', 'partial' => 'info', 'delivered' => 'success', 'closed' => 'dark', 'cancelled' => 'secondary'];

    protected $guarded = [];

    protected $casts = ['date' => 'date:Y-m-d', 'rent_amount' => 'decimal:2', 'rent_rate' => 'decimal:6', 'rent_base' => 'decimal:2', 'closed_at' => 'datetime', 'cancelled_at' => 'datetime'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function rentCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'rent_currency_id');
    }

    public function rentAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'rent_paid_account_id');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function closer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(GrnLine::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(GrnDelivery::class)->orderBy('id');
    }

    /** The DNs that stand (not cancelled). */
    public function activeDeliveries(): HasMany
    {
        return $this->hasMany(GrnDelivery::class)->whereNull('cancelled_at')->orderBy('id');
    }

    /** Where the GRN is on its way: 1 issued by the office, 2 goods going out on DNs, 3 closed. */
    public function step(): int
    {
        return match ($this->status) {
            'issued' => 1,
            'partial', 'delivered' => 2,
            default => 3,
        };
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['issued', 'partial'], true);
    }

    public function statusLabel(): string
    {
        return __(self::STATUSES[$this->status] ?? $this->status);
    }

    public function tone(): string
    {
        return self::TONES[$this->status] ?? 'secondary';
    }

    public function totalCartons(): int
    {
        return (int) $this->lines->sum('cartons');
    }

    public function deliveredCartons(): int
    {
        return (int) $this->lines->sum('delivered');
    }

    public function auditLabel(): string
    {
        return $this->number;
    }
}
