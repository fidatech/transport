<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One setting of the company, kept as key and value. */
class Setting extends Model
{
    /** What a new company starts with. Every figure can be changed on the Settings page. */
    public const DEFAULTS = [
        'default_cbm_rate' => '0',      // USD for one CBM, offered on a new goods line
        'default_kg_rate' => '0',       // USD for one kg
        'default_free_days' => '14',    // days before demurrage
        'eta_warning_days' => '3',      // a container this late after its ETA is shown in red
    ];


    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];
}
