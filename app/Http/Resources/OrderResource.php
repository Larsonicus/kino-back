<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        $session = $this->session;
        $cinemaSchedule = $session->hallSchedule->cinemaSchedule;

        return [
            'ticketNumber' => (string) $this->id,
            'movie' => new MovieResource($cinemaSchedule->schedule->movie),
            'cinema' => new CinemaResource($cinemaSchedule->cinema),
            'hall' => new HallResource($session->hall),
            'session' => new SessionResource($session),
            'listSeat' => $this->reservedSeats->map(function ($reserve) {
                $seat = $reserve->seat;

                return [
                    'id' => $seat->id,
                    'rowNumber' => $seat->row,
                    'seatNumber' => $seat->col,
                    'price' => $seat->price,
                    'isReserved' => true,
                ];
            }),
        ];
    }
}
