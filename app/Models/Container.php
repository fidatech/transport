<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use App\Support\Num;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A container (or a truck) loaded abroad with the goods of one or many customers. */
class Container extends Model
{
    use Audited;

    /** The way of a container, in order. */
    public const STATUSES = [
        'loading' => 'Loading',
        'sealed' => 'Sealed',
        'shipped' => 'Shipped',
        'in_transit' => 'In transit',
        'at_border' => 'At the border',
        'customs' => 'In customs',
        'arrived' => 'Arrived',
        'unloaded' => 'Unloaded in warehouse',
        'completed' => 'Completed',
    ];

    /** The colour of each status on lists. */
    public const TONES = [
        'loading' => 'secondary', 'sealed' => 'info', 'shipped' => 'primary', 'in_transit' => 'primary', 'at_border' => 'warning',
        'customs' => 'warning', 'arrived' => 'success', 'unloaded' => 'success', 'completed' => 'dark',
    ];

    public const SIZES = ['20GP' => '20 ft', '40GP' => '40 ft', '40HC' => '40 ft high cube', '45HC' => '45 ft high cube', 'LCL' => 'LCL (part of a container)', 'TRUCK' => 'Truck'];

    public const TYPES = ['shared' => 'Shared (many customers)', 'full' => 'Full (one customer)'];

    public const COUNTRIES = ['China', 'United Arab Emirates', 'Turkey', 'Iran', 'Pakistan', 'Uzbekistan', 'India', 'Kazakhstan', 'Turkmenistan', 'Other'];

    protected $guarded = [];

    protected $casts = [
        'loading_date' => 'date:Y-m-d', 'shipping_date' => 'date:Y-m-d', 'eta' => 'date:Y-m-d', 'arrival_date' => 'date:Y-m-d', 'unloaded_date' => 'date:Y-m-d',
        'capacity_cbm' => 'decimal:3', 'capacity_kg' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function loadingPort(): BelongsTo
    {
        return $this->belongsTo(Port::class, 'loading_port_id');
    }

    public function entryPort(): BelongsTo
    {
        return $this->belongsTo(Port::class, 'entry_port_id');
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransportRoute::class, 'route_id');
    }

    public function consignee(): BelongsTo
    {
        return $this->belongsTo(Party::class, 'consignee_id');
    }

    public function notifyParty(): BelongsTo
    {
        return $this->belongsTo(Party::class, 'notify_party_id');
    }

    public function shipper(): BelongsTo
    {
        return $this->belongsTo(Party::class, 'shipper_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ContainerItem::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(ContainerExpense::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(ContainerEvent::class)->orderByDesc('date')->orderByDesc('id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ContainerDocument::class);
    }

    public function statusLabel(): string
    {
        return __(self::STATUSES[$this->status] ?? $this->status);
    }

    public function tone(): string
    {
        return self::TONES[$this->status] ?? 'secondary';
    }

    /** Goods can be added and changed while the container is being loaded. */
    public function isOpen(): bool
    {
        return $this->status === 'loading';
    }

    /** How far along its way the container is, 0 to 100. */
    public function progress(): int
    {
        $keys = array_keys(self::STATUSES);
        $at = array_search($this->status, $keys, true);

        return $at === false ? 0 : (int) round($at * 100 / (count($keys) - 1));
    }

    /** "CN-000012 · MSKU1234567" */
    public function label(): string
    {
        return trim($this->code.($this->number ? ' · '.$this->number : ''));
    }

    /** Days late after the ETA, while it has not arrived; 0 when not late. */
    public function daysLate(): int
    {
        if (! $this->eta || in_array($this->status, ['arrived', 'unloaded', 'completed'], true)) {
            return 0;
        }

        return max(0, (int) $this->eta->diffInDays(today(), false));
    }

    /**
     * Totals of the goods, the charges and the costs of the container, in USD:
     * cartons, cbm, weight, income, cost, profit.
     */
    public function totals(): array
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();
        $cost = $this->expenses()->whereNull('cancelled_at')->sum('base_amount');
        $income = Num::sum($items->pluck('base_total'));

        return [
            'customers' => $items->pluck('customer_id')->unique()->count(),
            'cartons' => (int) $items->sum('cartons'),
            'pieces' => (int) $items->sum('pieces'),
            'cbm' => Num::round(Num::sum($items->pluck('cbm')), 3),
            'weight' => Num::money(Num::sum($items->pluck('weight'))),
            'goods_value' => Num::money(Num::sum($items->pluck('goods_value'))),
            'income' => Num::money($income),
            'cost' => Num::money($cost),
            'profit' => Num::money(Num::sub($income, $cost)),
        ];
    }

    public function auditLabel(): string
    {
        return $this->label();
    }
}
