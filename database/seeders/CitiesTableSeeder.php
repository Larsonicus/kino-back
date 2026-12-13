<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            ['name' => 'Москва', 'lat' => 55.7558, 'long' => 37.6173],
            ['name' => 'Санкт-Петербург', 'lat' => 59.9343, 'long' => 30.3351],
        ];

        City::insert($cities);
    }
}
