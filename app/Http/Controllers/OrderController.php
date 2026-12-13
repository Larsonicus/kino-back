<?php

namespace App\Http\Controllers;

use App\Dto\OrderDto;
use App\Http\Resources\MessageResource;
use App\Http\Resources\OrderResource;
use App\Models\HallSession;
use App\Models\Order;
use App\Models\SessionSeatReserve;
use Illuminate\Database\UniqueConstraintViolationException;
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
            ->select('orders.*')
            ->join('halls_sessions', 'halls_sessions.id', '=', 'orders.session_id')
            ->where('orders.user_id', Auth::id())
            ->orderBy('halls_sessions.start_time')
            ->orderBy('orders.id')
            ->get();

        return OrderResource::collection($orders);
    }

    public function store(Request $request)
    {
        $data = OrderDto::fromRequest($request);

        try {
            return DB::transaction(function () use ($data) {
                $session = HallSession::sharedLock()->findOrFail($data->sessionId);

                if ($session->start_time->isPast()) {
                    return MessageResource::error('Нельзя купить места на прошедший сеанс', 422);
                }

                $seatCount = $session->hall->seats()->whereKey($data->seatIds)->count();

                if ($seatCount !== count($data->seatIds)) {
                    throw ValidationException::withMessages([
                        'seatIds' => 'Выбранные места не найдены в зале этого сеанса.',
                    ]);
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'session_id' => $session->id,
                ]);

                $reservations = collect($data->seatIds)->sort()->map(fn ($seatId) => [
                    'session_id' => $session->id,
                    'order_id' => $order->id,
                    'seat_id' => $seatId,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);

                SessionSeatReserve::insert($reservations->all());

                return new OrderResource($order->load(self::RELATIONS));
            });
        } catch (UniqueConstraintViolationException $e) {
            $reservedIds = SessionSeatReserve::where('session_id', $data->sessionId)
                ->whereIn('seat_id', $data->seatIds)
                ->pluck('seat_id');

            if ($reservedIds->isEmpty()) {
                throw $e;
            }

            return MessageResource::error('Некоторые места уже забронированы', 409, [
                'seatIds' => $reservedIds,
            ]);
        }
    }
}
