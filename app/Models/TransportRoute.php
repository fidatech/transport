<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;

/** A road: Guangzhou → Kabul via Torkham. */
class TransportRoute extends Model
{
    use Audited;

    protected $table = 'routes';

    protected $guarded = [];

    public function label(): string
    {
        return $this->from.' → '.$this->to.($this->via ? ' ('.__('via').' '.$this->via.')' : '');
    }

    public function auditLabel(): string
    {
        return $this->label();
    }
}
