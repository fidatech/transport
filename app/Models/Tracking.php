<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tracking extends Model
{
    use HasFactory;
    protected $table = 'tracking';
    protected $fillable = ['container_number', 'date', 'location'];

    public function container(){
        return $this->belongsTo(Container::class, 'container_number');
    }
}
