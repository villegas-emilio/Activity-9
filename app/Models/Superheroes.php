<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Superheroes extends Model
{    
    protected $fillable = [
        'name',
        'real_name',
        'gender',
        'id_universe'
    ];

    public function universe(): BelongsTo
    {
        return $this->belongsTo(Universe::class, 'id_universe');
    }
}
