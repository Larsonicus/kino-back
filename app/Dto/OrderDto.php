<?php

namespace App\Dto;

use Illuminate\Http\Request;

class OrderDto
{
    public int $sessionId;

    public array $seatIds;

    private function __construct(int $sessionId, array $seatIds)
    {
        $this->sessionId = $sessionId;
        $this->seatIds = $seatIds;
    }

    public static function fromRequest(Request $request): self
    {
        $validated = $request->validate([
            'sessionId' => 'bail|required|integer:strict|min:1|exists:halls_sessions,id',
            'seatIds' => 'required|array|list|min:1',
            'seatIds.*' => 'bail|required|integer:strict|min:1|distinct',
        ]);

        return new self(
            sessionId: $validated['sessionId'],
            seatIds: $validated['seatIds']
        );
    }
}
