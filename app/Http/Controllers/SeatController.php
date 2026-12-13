<?php

namespace App\Http\Controllers;

use App\Http\Resources\MessageResource;
use App\Http\Resources\SeatDetailResource;
use App\Http\Resources\SeatResource;
use App\Models\Seat;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    public function index()
    {
        $seats = Seat::get();

        return SeatResource::collection($seats);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'row' => 'required|integer|min:1',
            'col' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'hall_id' => 'required|exists:halls,id',
        ]);

        $seat = Seat::create($validated);

        return new SeatDetailResource($seat);
    }

    public function show($id)
    {
        $seat = Seat::with('hall')->findOrFail($id);

        return new SeatDetailResource($seat);
    }

    public function update(Request $request, $id)
    {
        $seat = Seat::findOrFail($id);

        $validated = $request->validate([
            'row' => 'sometimes|integer|min:1',
            'col' => 'sometimes|integer|min:1',
            'price' => 'sometimes|numeric|min:0',
            'hall_id' => 'sometimes|exists:halls,id',
        ]);

        $seat->update($validated);

        return new SeatDetailResource($seat);
    }

    public function destroy($id)
    {
        $seat = Seat::findOrFail($id);
        $seat->delete();

        return new MessageResource('Seat deleted');
    }
}
