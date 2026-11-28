<?php

namespace App\Models;

use App\Models\Concerns\Audited;
use Illuminate\Database\Eloquent\Model;

/** A consignee, notify party or shipper, written on the invoice and packing list of a container. */
class Party extends Model
{
    use Audited;

    public const KINDS = ['consignee' => 'Consignee', 'notify' => 'Notify party', 'shipper' => 'Shipper'];

    protected $guarded = [];
}
