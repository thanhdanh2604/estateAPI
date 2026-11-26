<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $schools = [
            [
                'id' => 1,
                'name' => 'Trường Tiểu Học Trần Hưng Đạo',
                'level' => 'primary',
                'district' => 'Hoàn Kiếm',
                'latitude' => 21.0285,
                'longitude' => 105.8542,
            ],
            [
                'id' => 2,
                'name' => 'Trường THCS Ngô Sĩ Liên',
                'level' => 'secondary',
                'district' => 'Hoàn Kiếm',
                'latitude' => 21.0300,
                'longitude' => 105.8550,
            ],
            [
                'id' => 3,
                'name' => 'Trường THPT Chu Văn An',
                'level' => 'high',
                'district' => 'Ba Đình',
                'latitude' => 21.0400,
                'longitude' => 105.8350,
            ],
            [
                'id' => 4,
                'name' => 'Trường Mầm Non Hoa Hồng',
                'level' => 'preschool',
                'district' => 'Đống Đa',
                'latitude' => 21.0150,
                'longitude' => 105.8450,
            ],
            [
                'id' => 5,
                'name' => 'Trường Tiểu Học Thủ Đô',
                'level' => 'primary',
                'district' => 'Ba Đình',
                'latitude' => 21.0450,
                'longitude' => 105.8300,
            ],
            [
                'id' => 6,
                'name' => 'Trường THCS Kim Liên',
                'level' => 'secondary',
                'district' => 'Đống Đa',
                'latitude' => 21.0100,
                'longitude' => 105.8500,
            ],
            [
                'id' => 7,
                'name' => 'Trường THPT Phúc Thành',
                'level' => 'high',
                'district' => 'Hoàn Kiếm',
                'latitude' => 21.0250,
                'longitude' => 105.8600,
            ],
            [
                'id' => 8,
                'name' => 'Trường Tiểu Học Láng Hạ',
                'level' => 'primary',
                'district' => 'Đống Đa',
                'latitude' => 21.0050,
                'longitude' => 105.8520,
            ],
        ];

        DB::table('schools')->insert($schools);
    }
}
