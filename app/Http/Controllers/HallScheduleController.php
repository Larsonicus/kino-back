<?php

namespace App\Http\Controllers;

use App\Http\Resources\DeletedCountResource;
use App\Http\Resources\HallScheduleResource;
use App\Http\Resources\HallScheduleSummaryResource;
use App\Models\HallSchedule;
use Illuminate\Http\Request;

class HallScheduleController extends Controller
{
    public function index()
    {
        return HallScheduleSummaryResource::collection(HallSchedule::all());
    }

    public function show($id)
    {
        $hallSchedule = HallSchedule::findOrFail($id);

        return new HallScheduleResource($hallSchedule);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hall_id' => 'required|integer',
        ]);

        return new HallScheduleSummaryResource(HallSchedule::create($validated));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'hall_id' => 'required|integer',
        ]);

        $schedule = HallSchedule::findOrFail($id);
        $schedule->update($validated);

        return new HallScheduleSummaryResource($schedule);
    }

    public function destroy($id)
    {
        return new DeletedCountResource(HallSchedule::destroy($id));
    }
}
