<?php

namespace App\Http\Controllers;

use App\Dto\OrderDto;
use App\Http\Resources\MessageResource;
use App\Http\Resources\OrderResource;
use App\Models\HallSession;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const RELATIONS = [
        'session.hallSchedule.cinemaSchedule.schedule.movie',
        'session.hallSchedule.cinemaSchedule.cinema.city',
        'session.hallSchedule.cinemaSchedule.cinema.halls',
        'session.hall',
        'session.reservedSeats',
        'reservedSeats.seat',
    ];

    public function index()
    {
        $orders = Order::with(self::RELATIONS)
            ->where('user_id', Auth::id())
            ->get();

        return OrderResource::collection($orders);
    }

    public function store(Request $request)
    {
        $data = OrderDto::fromRequest($request);

        return DB::transaction(function () use ($data) {
            $session = HallSession::lockForUpdate()->findOrFail($data->sessionId);

            if ($session->start_time->isPast()) {
                return MessageResource::error('Нельзя купить места на прошедший сеанс', 422);
            }

            $seatCount = $session->hall->seats()->whereKey($data->seatIds)->count();

            if ($seatCount !== count($data->seatIds)) {
                throw ValidationException::withMessages([
                    'seatIds' => 'Выбранные места не найдены в зале этого сеанса.',
                ]);
            }

            $reservedIds = $session->reservedSeats()
                ->whereIn('seat_id', $data->seatIds)
                ->pluck('seat_id');

            if ($reservedIds->isNotEmpty()) {
                return MessageResource::error('Некоторые места уже забронированы', 409, [
                    'seatIds' => $reservedIds,
                ]);
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'session_id' => $session->id,
            ]);

            foreach ($data->seatIds as $seatId) {
                $session->reservedSeats()->create([
                    'order_id' => $order->id,
                    'seat_id' => $seatId,
                ]);
            }

            return new OrderResource($order->load(self::RELATIONS));
        });
    }
}
