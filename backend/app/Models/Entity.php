<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entity extends Model
{
    protected $table = 'entities';

    protected $fillable = [
        'name',
        'type',
        'segment',
        'region',
        'source',
    ];

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}