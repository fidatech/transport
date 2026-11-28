<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A warehouse of the company, with its manager, who hands goods over against a GRN. */
class Warehouse extends Model
{
    use Audited;

    public const BASES = ['carton' => 'a carton', 'cbm' => 'a CBM', 'ton' => 'a ton', 'fixed' => 'the whole GRN'];

    protected $guarded = [];

    protected $casts = ['rent_rate' => 'decimal:4', 'is_active' => 'boolean'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ContainerItem::class);
    }

    /**
     * The warehouses a user works with: the manager of a warehouse sees his own; people who issue
     * GRNs at the office, and the administrator, see all of them.
     */
    public function scopeVisibleTo($query, ?User $user)
    {
        if (! $user) {
            return $query->whereRaw('1 = 0');
        }
        if ($user->isAdmin() || $user->can('grn.view') && ! self::onlyManages($user)) {
            return $query;
        }

        return $query->where('manager_id', $user->id);
    }

    /** A warehouse manager who has no office work: he sees only the warehouses he runs. */
    public static function onlyManages(User $user): bool
    {
        return ! $user->isAdmin() && ! $user->can('grn.manage') && static::where('manager_id', $user->id)->exists();
    }
}
