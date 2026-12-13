<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_reports_ok_when_database_is_reachable(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson(['data' => ['status' => 'ok', 'database' => 'ok']]);
    }

    public function test_reports_unavailable_when_database_fails(): void
    {
        DB::shouldReceive('select')->once()->andThrow(new RuntimeException('connection refused'));

        $this->getJson('/api/health')
            ->assertStatus(503)
            ->assertExactJson(['data' => null, 'status' => 'fail', 'database' => 'unavailable']);
    }
}
