<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dish extends Model
{
    protected $fillable = ['name', 'restaurant_id', 'price_in_santim', 'is_fasting'];

    protected $casts = [
        'is_fasting'     => 'boolean',
        'price_in_santim' => 'integer',
    ];
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
