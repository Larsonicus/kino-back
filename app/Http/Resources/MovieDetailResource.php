<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class MovieDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return Arr::only(parent::toArray($request), [
            'id',
            'image',
            'name',
            'description',
            'age',
            'year',
            'genres',
            'countries',
            'rating_kinopoisk',
            'created_at',
            'updated_at',
        ]);
    }
}
