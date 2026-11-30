<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'icon'];

    /** A category has many notes. */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}
