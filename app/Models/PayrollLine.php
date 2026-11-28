<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollLine extends Model
{
    protected $guarded = [];

    protected $casts = ['salary' => 'decimal:2', 'gross' => 'decimal:2', 'tax' => 'decimal:2', 'net' => 'decimal:2'];

    public $timestamps = false;

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
