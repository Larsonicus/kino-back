<?php

namespace App\Http\Controllers;

use App\Dto\OrderDto;
use App\Exceptions\SeatReservationConflict;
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

                $this->reserveSeats($order, $data->seatIds);

                return new OrderResource($order->load(self::RELATIONS));
            });
        } catch (SeatReservationConflict) {
            $reservedIds = SessionSeatReserve::where('session_id', $data->sessionId)
                ->whereIn('seat_id', $data->seatIds)
                ->pluck('seat_id');

            $message = $reservedIds->isEmpty()
                ? 'Занятость мест изменилась. Обновите схему зала.'
                : 'Некоторые места уже забронированы';

            return MessageResource::error($message, 409, ['seatIds' => $reservedIds]);
        }
    }

    public function destroy(string $ticketNumber)
    {
        abort_unless(filter_var($ticketNumber, FILTER_VALIDATE_INT), 404);

        return DB::transaction(function () use ($ticketNumber) {
            $order = Order::lockForUpdate()->findOrFail($ticketNumber);

            if ($order->user_id !== Auth::id()) {
                return MessageResource::error('Нельзя отменить чужой заказ.', 403);
            }

            if (! $order->session->start_time->isFuture()) {
                return MessageResource::error('Сеанс уже начался.', 422);
            }

            $order->delete();

            return response()->noContent();
        });
    }

    private function reserveSeats(Order $order, array $seatIds): void
    {
        $reservations = collect($seatIds)->sort()->map(fn ($seatId) => [
            'session_id' => $order->session_id,
            'order_id' => $order->id,
            'seat_id' => $seatId,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,
        ]);

        try {
            SessionSeatReserve::insert($reservations->all());
        } catch (UniqueConstraintViolationException $e) {
            throw new SeatReservationConflict(previous: $e);
        }
    }
}
