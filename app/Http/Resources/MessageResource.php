<?php

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public static function error(string $message, int $status, array $additional = []): JsonResponse
    {
        return (new self($message))->additional($additional)->response()->setStatusCode($status);
    }

    public function toArray(Request $request): array
    {
        return ['data' => null, 'message' => $this->resource];
    }
}
