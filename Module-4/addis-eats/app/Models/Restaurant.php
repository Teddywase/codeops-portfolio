<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends Model
{
    protected $fillable = ['name', 'area', 'phone', 'opening_hours'];

    public function dishes(): HasMany
    {
        return $this->hasMany(Dish::class);
    }
}
