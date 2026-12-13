<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class HallScheduleSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return Arr::only(parent::toArray($request), [
            'id',
            'hall_id',
            'cinema_schedule_id',
            'created_at',
            'updated_at',
        ]);
    }
}
