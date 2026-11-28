<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;

/** A sea port, a dry port or a border crossing on the way to Afghanistan. */
class Port extends Model
{
    use Audited;

    public const KINDS = ['sea' => 'Sea port', 'dry' => 'Dry port', 'border' => 'Border crossing'];

    protected $guarded = [];

    public function label(): string
    {
        return $this->name.($this->country ? ', '.$this->country : '');
    }
}
