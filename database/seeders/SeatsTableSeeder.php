<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeatsTableSeeder extends Seeder
{
    public function run(): void
    {
        $places = [];

        $halls = DB::table('halls')->orderBy('id')->pluck('id');

        foreach ($halls as $hallId) {
            for ($row = 1; $row <= 5; $row++) {
                for ($col = 1; $col <= 5; $col++) {
                    $places[] = [
                        'row' => $row,
                        'col' => $col,
                        'price' => 900,
                        'hall_id' => $hallId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        DB::table('seats')->insert($places);
    }
}
