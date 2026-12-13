<?php

namespace Tests\Feature;

use App\Models\HallSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['jwt.secret' => Str::random(64)]);
    }

    public function test_each_account_sees_only_its_own_orders(): void
    {
        $this->seed();
        $session = HallSession::where('start_time', '>', now())->firstOrFail();
        $seats = $session->hall->seats()
            ->whereNotIn('id', $session->reservedSeats()->pluck('seat_id'))
            ->limit(2)
            ->pluck('id');

        $testToken = $this->login('test');
        $adminToken = $this->login('admin');

        $this->withBearerToken($testToken)->getJson('/api/order')
            ->assertOk()->assertExactJson(['data' => []]);
        $testTicket = $this->withBearerToken($testToken)->postJson('/api/order', [
            'sessionId' => $session->id,
            'seatIds' => [$seats[0]],
        ])->assertCreated()->json('data.ticketNumber');

        $this->withBearerToken($adminToken)->getJson('/api/order')
            ->assertOk()->assertExactJson(['data' => []]);
        $adminTicket = $this->withBearerToken($adminToken)->postJson('/api/order', [
            'sessionId' => $session->id,
            'seatIds' => [$seats[1]],
        ])->assertCreated()->json('data.ticketNumber');

        $this->assertNotSame($testTicket, $adminTicket);
        $this->withBearerToken($testToken)->getJson('/api/order')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.ticketNumber', $testTicket);
        $this->withBearerToken($adminToken)->getJson('/api/order')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.ticketNumber', $adminTicket);
    }

    public function test_orders_require_a_token(): void
    {
        $this->assertOrdersUnauthorized();
    }

    public function test_logout_invalidates_the_token(): void
    {
        $token = $this->login('test');
        $this->withBearerToken($token)->postJson('/api/auth/logout')->assertOk();

        $this->withBearerToken($token)->assertOrdersUnauthorized();
    }

    public function test_expired_token_is_rejected(): void
    {
        $token = $this->login('test');
        $this->withBearerToken($token)->getJson('/api/order')->assertOk();
        $this->travel(config('jwt.ttl') + 1)->minutes();

        $this->withBearerToken($token)->assertOrdersUnauthorized();
    }

    private function login(string $name): string
    {
        $credentials = ['name' => $name, 'password' => Str::random(16)];
        User::factory()->create($credentials);

        return $this->postJson('/api/auth/login', $credentials)->assertOk()->json('data.accessToken');
    }

    private function withBearerToken(string $token): self
    {
        auth('api')->forgetUser();
        auth('api')->unsetToken();

        return $this->withToken($token);
    }

    private function assertOrdersUnauthorized(): void
    {
        $error = ['data' => null, 'message' => 'Unauthenticated.'];

        $this->getJson('/api/order')->assertUnauthorized()->assertExactJson($error);
        $this->postJson('/api/order')->assertUnauthorized()->assertExactJson($error);
    }
}
