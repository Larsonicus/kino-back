<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HealthResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        if ($this->resource) {
            return ['status' => 'ok', 'database' => 'ok'];
        }

        return ['data' => null, 'status' => 'fail', 'database' => 'unavailable'];
    }

    public function withResponse(Request $request, JsonResponse $response): void
    {
        if (! $this->resource) {
            $response->setStatusCode(503);
        }
    }
}
