<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            ['id' => 1, 'code' => 'gym', 'name' => 'Gym'],
            ['id' => 2, 'code' => 'pool', 'name' => 'Swimming Pool'],
            ['id' => 3, 'code' => 'parking', 'name' => 'Parking'],
            ['id' => 4, 'code' => 'library', 'name' => 'Library'],
            ['id' => 5, 'code' => 'playground', 'name' => 'Playground'],
            ['id' => 6, 'code' => 'security', 'name' => '24/7 Security'],
            ['id' => 7, 'code' => 'bbq', 'name' => 'BBQ Area'],
            ['id' => 8, 'code' => 'garden', 'name' => 'Garden'],
            ['id' => 9, 'code' => 'elevator', 'name' => 'Elevator'],
            ['id' => 10, 'code' => 'wifi', 'name' => 'WiFi'],
        ];

        DB::table('amenities')->insert($amenities);
    }
}
