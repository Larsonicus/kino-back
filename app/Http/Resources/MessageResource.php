<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public static function error(string $message, int $status): JsonResponse
    {
        return (new self($message))->response()->setStatusCode($status);
    }

    public function toArray(Request $request): array
    {
        return ['data' => null, 'message' => $this->resource];
    }
}
