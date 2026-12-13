<?php

namespace Tests\Feature;

use App\Models\HallSession;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\CinemasTableSeeder;
use Database\Seeders\CitiesTableSeeder;
use Database\Seeders\HallsTableSeeder;
use Database\Seeders\MoviesTableSeeder;
use Database\Seeders\ScheduleSeeder;
use Database\Seeders\SeatsTableSeeder;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OrderCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_cancel_and_rebook_the_released_seats(): void
    {
        $this->actingAs(User::factory()->create());
        $session = $this->futureSession();
        [$first, $second, $third] = $session->hall->seats()->limit(3)->pluck('id');
        $ticket = $this->book($session, [$first, $second]);
        $otherTicket = $this->book($session, [$third]);

        $this->deleteJson("/api/order/{$ticket}")->assertNoContent();

        $this->getJson('/api/order')->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.ticketNumber', $otherTicket);

        $seats = $this->getJson("/api/session/{$session->id}")->assertOk()
            ->collect('data.listSelectedSeat')->pluck('isReserved', 'id');
        $this->assertFalse($seats[$first]);
        $this->assertFalse($seats[$second]);
        $this->assertTrue($seats[$third]);

        $this->deleteJson("/api/order/{$ticket}")->assertNotFound()
            ->assertExactJson(['data' => null, 'message' => 'Not Found!']);

        $this->book($session, [$first, $second]);
    }

    public function test_cancellation_after_a_booking_conflict_leaves_no_occupied_seats_in_the_error(): void
    {
        $this->actingAs(User::factory()->create());
        $session = $this->futureSession();
        $seatId = $session->hall->seats()->firstOrFail()->id;
        $ticket = $this->book($session, [$seatId]);

        Event::listen(TransactionRolledBack::class, fn () => Order::destroy($ticket));

        $this->actingAs(User::factory()->create())
            ->postJson('/api/order', ['sessionId' => $session->id, 'seatIds' => [$seatId]])
            ->assertConflict()
            ->assertExactJson(['data' => null, 'message' => 'Занятость мест изменилась. Обновите схему зала.', 'seatIds' => []]);

        $this->book($session, [$seatId]);
    }

    public function test_another_user_cannot_cancel_the_order(): void
    {
        $this->actingAs(User::factory()->create());
        $session = $this->futureSession();
        $seatId = $session->hall->seats()->firstOrFail()->id;
        $ticket = $this->book($session, [$seatId]);

        $this->actingAs(User::factory()->create())
            ->deleteJson("/api/order/{$ticket}")->assertForbidden()
            ->assertExactJson(['data' => null, 'message' => 'Нельзя отменить чужой заказ.']);

        $this->assertDatabaseHas('sessions_seats_reserve', ['order_id' => $ticket, 'seat_id' => $seatId]);
    }

    public function test_cancellation_is_rejected_from_the_start_of_the_session(): void
    {
        $this->actingAs(User::factory()->create());
        $session = $this->futureSession();
        $seatId = $session->hall->seats()->firstOrFail()->id;
        $ticket = $this->book($session, [$seatId]);

        $this->travelTo($session->start_time);
        $this->deleteJson("/api/order/{$ticket}")->assertUnprocessable()
            ->assertExactJson(['data' => null, 'message' => 'Сеанс уже начался.']);

        $this->travel(1)->minute();
        $this->deleteJson("/api/order/{$ticket}")->assertUnprocessable();
        $this->assertDatabaseHas('sessions_seats_reserve', ['order_id' => $ticket, 'seat_id' => $seatId]);
    }

    public function test_cancellation_requires_authentication(): void
    {
        $this->deleteJson('/api/order/1')->assertUnauthorized()
            ->assertExactJson(['data' => null, 'message' => 'Unauthenticated.']);
    }

    private function futureSession(): HallSession
    {
        $this->seed([
            CitiesTableSeeder::class,
            CinemasTableSeeder::class,
            HallsTableSeeder::class,
            SeatsTableSeeder::class,
            MoviesTableSeeder::class,
            ScheduleSeeder::class,
        ]);

        return HallSession::where('start_time', '>', now())->firstOrFail();
    }

    private function book(HallSession $session, array $seatIds): string
    {
        return $this->postJson('/api/order', [
            'sessionId' => $session->id,
            'seatIds' => $seatIds,
        ])->assertCreated()->json('data.ticketNumber');
    }
}
