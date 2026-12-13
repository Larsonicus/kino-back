<?php

namespace Database\Seeders;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $today = today()->toImmutable();
        $movies = Movie::orderBy('id')->pluck('id');
        $cinemas = Cinema::with('halls')->orderBy('id')->get();

        foreach ([0, 1, 3, 4, 5, 6] as $offset) {
            $schedule = Schedule::create([
                'date' => $today->addDays($offset)->toDateString(),
                'movie_id' => $movies[$offset % $movies->count()],
            ]);

            foreach ($cinemas as $cinema) {
                $this->seedCinemaSchedule($schedule, $cinema);
            }
        }
    }

    private function seedCinemaSchedule(Schedule $schedule, Cinema $cinema): void
    {
        $date = $schedule->date->toImmutable();
        $cinemaSchedule = $schedule->cinemaSchedules()->create(['cinema_id' => $cinema->id]);

        foreach ($cinema->halls as $hall) {
            $hallSchedule = $cinemaSchedule->hallSchedules()->create(['hall_id' => $hall->id]);

            foreach ([16, 19] as $hour) {
                $start = $date->setTime($hour, 0);
                $hallSchedule->sessions()->create([
                    'hall_id' => $hall->id,
                    'start_time' => $start,
                    'end_time' => $start->addHours(2),
                ]);
            }
        }
    }
}
