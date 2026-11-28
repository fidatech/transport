<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A scanned paper of a container (B/L, invoice, customs declaration, photo), kept encrypted. */
class ContainerDocument extends Model
{
    public const KINDS = ['bl' => 'Bill of lading', 'invoice' => 'Invoice', 'packing' => 'Packing list', 'customs' => 'Customs declaration', 'photo' => 'Photo', 'other' => 'Other'];

    protected $guarded = [];

    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
