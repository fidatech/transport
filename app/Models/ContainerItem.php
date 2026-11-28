<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** The goods of one customer in a container: one line of the packing list, charged to the customer. */
class ContainerItem extends Model
{
    use Concerns\Audited;

    /** What the rate is charged on. */
    public const BASES = ['cbm' => 'per CBM', 'kg' => 'per kg', 'ton' => 'per ton', 'carton' => 'per carton', 'piece' => 'per piece', 'fixed' => 'fixed amount'];

    protected $guarded = [];

    protected $casts = [
        'cbm' => 'decimal:3', 'weight' => 'decimal:2', 'rate' => 'decimal:4', 'exchange_rate' => 'decimal:6', 'amount' => 'decimal:2', 'discount' => 'decimal:2',
        'total' => 'decimal:2', 'base_total' => 'decimal:2', 'goods_value' => 'decimal:2', 'sample_taken' => 'boolean',
    ];

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function grnLines(): HasMany
    {
        return $this->hasMany(GrnLine::class);
    }

    /** The quantity the rate is charged on. */
    public function chargedQuantity(): string
    {
        return match ($this->basis) {
            'cbm' => (string) $this->cbm,
            'kg' => (string) $this->weight,
            'ton' => \App\Support\Num::div($this->weight, 1000),
            'carton' => (string) $this->cartons,
            'piece' => (string) $this->pieces,
            default => '1',
        };
    }

    /** Cartons promised on GRNs that are still open but not handed over yet. */
    public function reserved(): int
    {
        return (int) GrnLine::where('container_item_id', $this->id)
            ->whereHas('grn', fn ($q) => $q->whereIn('status', ['issued', 'partial']))
            ->selectRaw('COALESCE(SUM(cartons - delivered), 0) as left_over')->value('left_over');
    }

    /** Cartons still in the warehouse. */
    public function inStock(): int
    {
        return max(0, (int) $this->cartons - (int) $this->cartons_delivered);
    }

    /** Cartons in the warehouse that no open GRN has promised yet. */
    public function available(): int
    {
        return max(0, $this->inStock() - $this->reserved());
    }

    public function auditLabel(): string
    {
        return trim(($this->mark ? $this->mark.' ' : '').$this->description);
    }
}
