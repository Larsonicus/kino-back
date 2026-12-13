<?php

namespace Database\Seeders;

use App\Models\HallSession;
use App\Models\Seat;
use Illuminate\Database\Seeder;

class SessionsSeatsReserveTableSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = HallSession::all();

        foreach ($sessions as $session) {
            $allSeats = Seat::where('hall_id', $session->hall_id)->get();

            $countReserved = max(1, intval($allSeats->count() * 0.3));
            $reservedSeats = $allSeats->shuffle()->take($countReserved);

            $session->reservedSeats()->createMany(
                $reservedSeats->map(fn ($seat) => ['seat_id' => $seat->id])
            );
        }
    }
}
