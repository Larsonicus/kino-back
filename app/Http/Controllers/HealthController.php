<?php

namespace App\Http\Controllers;

use App\Http\Resources\HealthResource;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): HealthResource
    {
        try {
            DB::select('select 1');
        } catch (Throwable) {
            return new HealthResource(false);
        }

        return new HealthResource(true);
    }
}
