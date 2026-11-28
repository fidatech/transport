<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A group of the chart of accounts. Its nature decides where its accounts stand in the balance sheet and the income statement. */
class AccountCategory extends Model
{
    use Audited;

    public const NATURES = ['asset' => 'Assets', 'liability' => 'Liabilities', 'equity' => 'Capital', 'income' => 'Income', 'expense' => 'Expenses'];

    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_system' => 'boolean', 'is_container_cost' => 'boolean'];
    }

    public function accounts(): HasMany
    {
        return $this->hasMany(Account::class);
    }

    public function scopeContainerCosts($query)
    {
        return $query->where('nature', 'expense')->where('is_container_cost', true)->orderBy('sort');
    }

    public static function byKey(string $key): self
    {
        return static::where('key', $key)->firstOrFail();
    }

    /** Name in the language of the screen. */
    public function label(): string
    {
        return (text_dir() === 'rtl' ? $this->name_local : null) ?: __($this->name);
    }
}
