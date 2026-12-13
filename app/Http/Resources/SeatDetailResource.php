<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class SeatDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return Arr::only(parent::toArray($request), [
            'id',
            'row',
            'col',
            'price',
            'hall_id',
            'created_at',
            'updated_at',
            'hall',
        ]);
    }
}
