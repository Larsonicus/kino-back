<?php

namespace Database\Seeders;

use App\Models\HallSession;
use Illuminate\Database\Seeder;

class SessionsSeatsReserveTableSeeder extends Seeder
{
    public function run(): void
    {
        $session = HallSession::whereDate('start_time', today()->addDay())
            ->orderBy('start_time')
            ->orderBy('id')
            ->firstOrFail();

        $seat = $session->hall->seats()->where('row', 1)->where('col', 5)->firstOrFail();

        $session->reservedSeats()->create(['seat_id' => $seat->id]);
    }
}
