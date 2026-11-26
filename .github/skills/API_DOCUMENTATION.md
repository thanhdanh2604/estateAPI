# Estate API Documentation

## Overview
Đây là API RESTful cho ứng dụng quản lý bất động sản. API cung cấp các endpoint để quản lý bất động sản, trường học, và tiện ích.

## Base URL
```
http://localhost:8000/api/v1
```

## Authentication
Hiện tại API không yêu cầu authentication. Trong production, bạn nên thêm token-based authentication (JWT).

---

## Estates (Bất động sản)

### 1. Lấy danh sách bất động sản
**GET** `/estates`

#### Query Parameters:
- `status` (optional): `available`, `reserved`, `sold`
- `property_type` (optional): `apartment`, `house`, `townhouse`, `villa`
- `district` (optional): Tên quận
- `min_price` (optional): Giá tối thiểu (VND)
- `max_price` (optional): Giá tối đa (VND)
- `min_area` (optional): Diện tích tối thiểu (m²)
- `max_area` (optional): Diện tích tối đa (m²)
- `bedrooms` (optional): Số phòng ngủ
- `bathrooms` (optional): Số phòng tắm
- `search` (optional): Tìm kiếm theo tiêu đề, địa chỉ, hoặc mô tả
- `latitude` & `longitude` (optional): Tìm kiếm gần vị trí (kèm radius)
- `radius` (optional): Bán kính tìm kiếm (km), mặc định = 5
- `sort_by` (optional): Sắp xếp theo trường (mặc định: `listed_at`)
- `sort_order` (optional): `asc` hoặc `desc` (mặc định: `desc`)
- `per_page` (optional): Số bản ghi trên trang (mặc định: 15)

#### Example:
```bash
GET /estates?property_type=apartment&district=Hoan Kiem&min_price=1000000000&max_price=5000000000&per_page=10
```

#### Response:
```json
{
  "data": [
    {
      "id": 1,
      "code": "EST001",
      "title": "Apartment in city center",
      "property_type": "apartment",
      "district": "Hoan Kiem",
      "address": "123 Tran Hung Dao",
      "price_vnd": 2500000000,
      "area_m2": 85.50,
      "bedrooms": 2,
      "bathrooms": 2,
      "status": "available",
      "legal_status": "Full ownership",
      "direction": "East",
      "furnishing": "Full",
      "latitude": 21.0285,
      "longitude": 105.8542,
      "description": "Modern apartment with full amenities",
      "listed_at": "2024-11-25"
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

### 2. Lấy chi tiết bất động sản
**GET** `/estates/{id}`

#### Response:
```json
{
  "id": 1,
  "code": "EST001",
  "title": "Apartment in city center",
  "property_type": "apartment",
  "district": "Hoan Kiem",
  "address": "123 Tran Hung Dao",
  "price_vnd": 2500000000,
  "area_m2": 85.50,
  "bedrooms": 2,
  "bathrooms": 2,
  "status": "available",
  "legal_status": "Full ownership",
  "direction": "East",
  "furnishing": "Full",
  "latitude": 21.0285,
  "longitude": 105.8542,
  "description": "Modern apartment with full amenities",
  "listed_at": "2024-11-25",
  "amenities": [
    {
      "id": 1,
      "code": "gym",
      "name": "Gym"
    },
    {
      "id": 2,
      "code": "pool",
      "name": "Swimming Pool"
    }
  ],
  "schools": [
    {
      "id": 1,
      "name": "School name",
      "level": "primary",
      "district": "Hoan Kiem",
      "latitude": 21.0300,
      "longitude": 105.8550,
      "pivot": {
        "distance_km": 0.5
      }
    }
  ]
}
```

---

### 3. Tạo bất động sản
**POST** `/estates`

#### Request Body:
```json
{
  "code": "EST002",
  "title": "Villa in District 7",
  "property_type": "villa",
  "district": "District 7",
  "address": "456 Nguyen Van A",
  "price_vnd": 15000000000,
  "area_m2": 200.00,
  "bedrooms": 4,
  "bathrooms": 3,
  "status": "available",
  "legal_status": "Full ownership",
  "direction": "South",
  "furnishing": "Full",
  "latitude": 21.0150,
  "longitude": 105.7300,
  "description": "Luxurious villa with garden",
  "listed_at": "2024-11-25",
  "amenity_ids": [1, 2, 3],
  "schools": [
    {
      "id": 1,
      "distance_km": 1.5
    },
    {
      "id": 2,
      "distance_km": 2.0
    }
  ]
}
```

#### Response: `201 Created`
Trả về chi tiết bất động sản vừa tạo.

---

### 4. Cập nhật bất động sản
**PUT** `/estates/{id}`

#### Request Body:
```json
{
  "status": "reserved",
  "price_vnd": 2400000000
}
```

#### Response: `200 OK`
Trả về chi tiết bất động sản đã cập nhật.

---

### 5. Xóa bất động sản
**DELETE** `/estates/{id}`

#### Response: `200 OK`
```json
{
  "message": "Estate deleted successfully"
}
```

---

### 6. Thống kê bất động sản
**GET** `/estates/stats/overview`

#### Response:
```json
{
  "total_estates": 150,
  "available": 95,
  "reserved": 30,
  "sold": 25,
  "by_property_type": [
    {
      "property_type": "apartment",
      "count": 60
    },
    {
      "property_type": "house",
      "count": 50
    }
  ],
  "by_district": [
    {
      "district": "Hoan Kiem",
      "count": 40
    },
    {
      "district": "District 7",
      "count": 35
    }
  ],
  "average_price": 5000000000,
  "average_area": 95.50
}
```

---

## Schools (Trường học)

### 1. Lấy danh sách trường học
**GET** `/schools`

#### Query Parameters:
- `level` (optional): `preschool`, `primary`, `secondary`, `high`
- `district` (optional): Tên quận
- `search` (optional): Tìm kiếm theo tên
- `per_page` (optional): Số bản ghi trên trang (mặc định: 15)

#### Example:
```bash
GET /schools?level=primary&district=Hoan Kiem
```

---

### 2. Lấy chi tiết trường học
**GET** `/schools/{id}`

---

### 3. Tạo trường học
**POST** `/schools`

#### Request Body:
```json
{
  "name": "Nguyen Hue School",
  "level": "primary",
  "district": "Hoan Kiem",
  "latitude": 21.0300,
  "longitude": 105.8550
}
```

---

### 4. Cập nhật trường học
**PUT** `/schools/{id}`

---

### 5. Xóa trường học
**DELETE** `/schools/{id}`

---

### 6. Thống kê trường học
**GET** `/schools/stats/overview`

#### Response:
```json
{
  "total_schools": 50,
  "by_level": [
    {
      "level": "primary",
      "count": 20
    },
    {
      "level": "secondary",
      "count": 15
    }
  ],
  "by_district": [
    {
      "district": "Hoan Kiem",
      "count": 10
    }
  ]
}
```

---

## Amenities (Tiện ích)

### 1. Lấy danh sách tiện ích
**GET** `/amenities`

#### Query Parameters:
- `search` (optional): Tìm kiếm theo tên hoặc mã
- `per_page` (optional): Số bản ghi trên trang (mặc định: 50)

---

### 2. Lấy chi tiết tiện ích
**GET** `/amenities/{id}`

---

### 3. Tạo tiện ích
**POST** `/amenities`

#### Request Body:
```json
{
  "code": "parking",
  "name": "Parking"
}
```

---

### 4. Cập nhật tiện ích
**PUT** `/amenities/{id}`

---

### 5. Xóa tiện ích
**DELETE** `/amenities/{id}`

---

## Error Responses

### 404 Not Found
```json
{
  "error": "Estate not found"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "code": [
      "The code has already been taken."
    ],
    "price_vnd": [
      "The price vnd must be greater than 0."
    ]
  }
}
```

---

## Common Use Cases

### Tìm căn hộ trong khoảng giá
```bash
GET /estates?property_type=apartment&min_price=1000000000&max_price=3000000000
```

### Tìm bất động sản gần địa chỉ
```bash
GET /estates?latitude=21.0285&longitude=105.8542&radius=2
```

### Tìm trường học gần bất động sản
```bash
GET /estates/1  # Lấy bất động sản chi tiết, bao gồm schools nearby
```

### Phân tích thị trường
```bash
GET /estates/stats/overview
GET /schools/stats/overview
```

---

## Setup Instructions

### Prerequisites
- PHP 8.3+
- Composer
- MySQL 8.0+

### Installation

1. **Clone repository**
```bash
git clone <repository-url>
cd estateAPI
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Update database config in .env**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=estate_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations**
```bash
php artisan migrate
```

6. **Seed sample data (optional)**
```bash
php artisan db:seed
```

7. **Start development server**
```bash
php artisan serve
# hoặc
php artisan dev
```

API sẽ chạy tại: `http://localhost:8000/api/v1`

---

## Testing with cURL

### Create Estate
```bash
curl -X POST http://localhost:8000/api/v1/estates \
  -H "Content-Type: application/json" \
  -d '{
    "code": "EST001",
    "title": "Apartment",
    "property_type": "apartment",
    "district": "Hoan Kiem",
    "address": "123 Tran Hung Dao",
    "price_vnd": 2500000000,
    "area_m2": 85.50,
    "bedrooms": 2,
    "bathrooms": 2,
    "status": "available",
    "legal_status": "Full ownership",
    "listed_at": "2024-11-25"
  }'
```

### Get Estates
```bash
curl http://localhost:8000/api/v1/estates?property_type=apartment&per_page=10
```

### Update Estate
```bash
curl -X PUT http://localhost:8000/api/v1/estates/1 \
  -H "Content-Type: application/json" \
  -d '{
    "status": "reserved",
    "price_vnd": 2400000000
  }'
```

### Delete Estate
```bash
curl -X DELETE http://localhost:8000/api/v1/estates/1
```

---

## Notes
- Tất cả giá tiền đều tính bằng VND (Việt Nam Đồng)
- Diện tích tính bằng m² (mét vuông)
- Khoảng cách tính bằng km (kilômét)
- Latitude/Longitude sử dụng định dạng WGS84 (thập phân độ)
