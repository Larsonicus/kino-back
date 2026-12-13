<?php

namespace App\Http\Controllers;

use App\Dto\GetSchedulesDto;
use App\Http\Resources\MessageResource;
use App\Http\Resources\ScheduleResource;
use App\Http\Resources\ScheduleSummaryResource;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $dto = GetSchedulesDto::fromRequest($request);
        $cityId = $dto->cityId;

        $schedules = Schedule::with([
            'movie',
            'cinemaSchedules.cinema.city',
            'cinemaSchedules.hallSchedules.hall',
            'cinemaSchedules.hallSchedules.sessions.reservedSeats',
        ])
            ->whereDate('date', $dto->date)
            ->get()
            ->map(function ($schedule) use ($cityId) {
                $schedule->setRelation('cinemaSchedules',
                    $schedule->cinemaSchedules->filter(function ($cinemaSchedule) use ($cityId) {
                        return $cinemaSchedule->cinema->city_id == $cityId
                            && $cinemaSchedule->hallSchedules->isNotEmpty();
                    })
                );

                return $schedule;
            })
            ->filter(function ($schedule) {
                return $schedule->cinemaSchedules->isNotEmpty();
            });

        return ScheduleResource::collection($schedules);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'movie_id' => 'required|exists:movies,id',
        ]);

        $schedule = Schedule::create($data);

        return new ScheduleSummaryResource($schedule);
    }

    public function show($id)
    {
        $schedule = Schedule::findOrFail($id);

        return new ScheduleSummaryResource($schedule);
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $data = $request->validate([
            'date' => 'sometimes|date',
            'movie_id' => 'sometimes|exists:movies,id',
        ]);

        $schedule->update($data);

        return new ScheduleSummaryResource($schedule);
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return new MessageResource('Movie deleted successfully.');
    }
}
