<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $guarded = [];

    protected $casts = ['level' => 'integer'];

    public const LEVELS = [1 => 'Supervisory board', 2 => 'Officers', 3 => 'Staff'];

    public function label(): string
    {
        return (text_dir() === 'rtl' ? $this->name_local : null) ?: __($this->name);
    }
}
