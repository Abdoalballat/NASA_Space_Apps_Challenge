<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Priority extends Model
{
    protected $guarded = [];
    protected $fillable = [
    'name'
];

    public function farms(): BelongsToMany
    {
        return $this->belongsToMany(Farm::class);
    }
}