<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'Name'=> $this->name,
            'Area'=> $this->area,
            'Phone'=> $this->phone,
            'Opening_hours'=> $this->opening_hours,
        ];

    }
}
