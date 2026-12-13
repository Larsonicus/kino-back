<?php

namespace App\Http\Resources;

use App\Models\Seat;
use Illuminate\Http\Resources\Json\JsonResource;

class SessionResource extends JsonResource
{
    public function toArray($request)
    {
        $seats = Seat::where('hall_id', $this->hall_id)->get();
        $reservations = $this->reservedSeats->keyBy('seat_id');

        foreach ($seats as $seat) {
            $seat->isReserved = $reservations->has($seat->id);
        }

        return [
            'id' => $this->id,
            'hallScheduleId' => $this->hall_schedule_id,
            'hallId' => $this->hall_id,
            'startTime' => $this->start_time->toDateTimeString(),
            'endTime' => $this->end_time->toDateTimeString(),
            'listSelectedSeat' => SessionSeatResource::collection($seats),
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,
        ];
    }
}
