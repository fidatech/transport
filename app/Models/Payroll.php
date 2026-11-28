<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $guarded = [];

    protected $casts = ['date' => 'date:Y-m-d', 'gross' => 'decimal:2', 'tax' => 'decimal:2', 'net' => 'decimal:2', 'cancelled_at' => 'datetime'];

    public function lines(): HasMany
    {
        return $this->hasMany(PayrollLine::class);
    }

    public function paidAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'paid_account_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }

    public function auditLabel(): string
    {
        return $this->number;
    }
}
