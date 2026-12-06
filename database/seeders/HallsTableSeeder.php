<?php

namespace Database\Seeders;

use App\Models\Cinema;
use App\Models\Hall;
use Illuminate\Database\Seeder;

class HallsTableSeeder extends Seeder
{
    public function run(): void
    {
        $halls = [];

        $cinemas = Cinema::all();

        $halls = Cinema::all()->flatMap(function ($cinema) {
            return [
                ['name' => 'Большой зал', 'cinema_id' => $cinema->id, 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Малый зал', 'cinema_id' => $cinema->id, 'created_at' => now(), 'updated_at' => now()],
            ];
        });

        Hall::insert($halls->toArray());
    }
}
