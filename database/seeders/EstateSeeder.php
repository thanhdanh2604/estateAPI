<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstateSeeder extends Seeder
{
    public function run(): void
    {
        $estates = [
            [
                'id' => 1,
                'code' => 'EST001',
                'title' => 'Căn hộ cao cấp trung tâm thành phố',
                'property_type' => 'apartment',
                'district' => 'Hoàn Kiếm',
                'address' => '123 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội',
                'price_vnd' => 2500000000,
                'area_m2' => 85.50,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'status' => 'available',
                'legal_status' => 'Full ownership',
                'direction' => 'East',
                'furnishing' => 'Full',
                'latitude' => 21.0285,
                'longitude' => 105.8542,
                'description' => 'Căn hộ hiện đại với đầy đủ tiện ích, view thành phố tuyệt đẹp',
                'listed_at' => '2024-11-20',
            ],
            [
                'id' => 2,
                'code' => 'EST002',
                'title' => 'Biệt thự sang trọng quận 7',
                'property_type' => 'villa',
                'district' => 'Quận 7',
                'address' => '456 Nguyễn Văn A, Quận 7, TP. HCM',
                'price_vnd' => 15000000000,
                'area_m2' => 200.00,
                'bedrooms' => 4,
                'bathrooms' => 3,
                'status' => 'available',
                'legal_status' => 'Full ownership',
                'direction' => 'South',
                'furnishing' => 'Full',
                'latitude' => 21.0150,
                'longitude' => 105.7300,
                'description' => 'Biệt thự sang trọng có hồ bơi riêng, vườn rộng',
                'listed_at' => '2024-11-15',
            ],
            [
                'id' => 3,
                'code' => 'EST003',
                'title' => 'Nhà phố 3 tầng Ba Đình',
                'property_type' => 'house',
                'district' => 'Ba Đình',
                'address' => '789 Liễu Giai, Ba Đình, Hà Nội',
                'price_vnd' => 5000000000,
                'area_m2' => 120.00,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'status' => 'reserved',
                'legal_status' => 'Full ownership',
                'direction' => 'North',
                'furnishing' => 'Basic',
                'latitude' => 21.0400,
                'longitude' => 105.8350,
                'description' => 'Nhà phố 3 tầng gần phố cổ, vị trí đắc địa',
                'listed_at' => '2024-11-10',
            ],
            [
                'id' => 4,
                'code' => 'EST004',
                'title' => 'Townhouse hiện đại Đống Đa',
                'property_type' => 'townhouse',
                'district' => 'Đống Đa',
                'address' => '321 Láng Hạ, Đống Đa, Hà Nội',
                'price_vnd' => 3500000000,
                'area_m2' => 95.00,
                'bedrooms' => 3,
                'bathrooms' => 2,
                'status' => 'available',
                'legal_status' => 'Full ownership',
                'direction' => 'West',
                'furnishing' => 'Full',
                'latitude' => 21.0050,
                'longitude' => 105.8520,
                'description' => 'Townhouse hiện đại với thiết kế hiện đại, an ninh tốt',
                'listed_at' => '2024-11-18',
            ],
            [
                'id' => 5,
                'code' => 'EST005',
                'title' => 'Căn hộ 1 phòng ngủ trung tâm',
                'property_type' => 'apartment',
                'district' => 'Hoàn Kiếm',
                'address' => '567 Hàng Bồ, Hoàn Kiếm, Hà Nội',
                'price_vnd' => 1800000000,
                'area_m2' => 55.00,
                'bedrooms' => 1,
                'bathrooms' => 1,
                'status' => 'sold',
                'legal_status' => 'Full ownership',
                'direction' => 'South',
                'furnishing' => 'Full',
                'latitude' => 21.0320,
                'longitude' => 105.8480,
                'description' => 'Studio/1 phòng ngủ gọn gàng cho người độc thân',
                'listed_at' => '2024-10-20',
            ],
        ];

        DB::table('estates')->insert($estates);

        // Attach amenities to estates
        DB::table('estate_amenities')->insert([
            ['estate_id' => 1, 'amenity_id' => 1], // Gym
            ['estate_id' => 1, 'amenity_id' => 2], // Pool
            ['estate_id' => 1, 'amenity_id' => 3], // Parking
            ['estate_id' => 1, 'amenity_id' => 6], // Security
            ['estate_id' => 2, 'amenity_id' => 2], // Pool
            ['estate_id' => 2, 'amenity_id' => 7], // BBQ Area
            ['estate_id' => 2, 'amenity_id' => 8], // Garden
            ['estate_id' => 2, 'amenity_id' => 6], // Security
            ['estate_id' => 3, 'amenity_id' => 3], // Parking
            ['estate_id' => 3, 'amenity_id' => 6], // Security
            ['estate_id' => 4, 'amenity_id' => 1], // Gym
            ['estate_id' => 4, 'amenity_id' => 3], // Parking
            ['estate_id' => 4, 'amenity_id' => 6], // Security
            ['estate_id' => 4, 'amenity_id' => 10], // WiFi
            ['estate_id' => 5, 'amenity_id' => 3], // Parking
            ['estate_id' => 5, 'amenity_id' => 6], // Security
            ['estate_id' => 5, 'amenity_id' => 10], // WiFi
        ]);

        // Attach schools to estates
        DB::table('estate_schools')->insert([
            ['estate_id' => 1, 'school_id' => 1, 'distance_km' => 0.5],
            ['estate_id' => 1, 'school_id' => 2, 'distance_km' => 1.0],
            ['estate_id' => 1, 'school_id' => 7, 'distance_km' => 1.5],
            ['estate_id' => 2, 'school_id' => 2, 'distance_km' => 2.5],
            ['estate_id' => 2, 'school_id' => 6, 'distance_km' => 1.8],
            ['estate_id' => 3, 'school_id' => 3, 'distance_km' => 0.8],
            ['estate_id' => 3, 'school_id' => 5, 'distance_km' => 0.5],
            ['estate_id' => 4, 'school_id' => 6, 'distance_km' => 0.3],
            ['estate_id' => 4, 'school_id' => 8, 'distance_km' => 0.7],
            ['estate_id' => 4, 'school_id' => 4, 'distance_km' => 1.2],
            ['estate_id' => 5, 'school_id' => 1, 'distance_km' => 0.4],
            ['estate_id' => 5, 'school_id' => 2, 'distance_km' => 0.9],
        ]);
    }
}
