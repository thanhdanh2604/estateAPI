# Estate API - Real Estate Management System

Đây là một API RESTful hoàn chỉnh để quản lý bất động sản, được xây dựng bằng **Laravel 13** với MySQL.

## ✨ Tính năng

### 🏢 Quản lý Bất động sản (Estates)
- Liệt kê, tạo, cập nhật, xóa bất động sản
- Lọc theo: loại BĐS, quận, giá tiền, diện tích, số phòng
- Tìm kiếm theo tiêu đề, địa chỉ, mô tả
- Tìm kiếm theo vị trí địa lý (gần vị trí)
- Sắp xếp linh hoạt
- Thống kê BĐS (tổng số, theo trạng thái, loại, quận, giá trung bình)

### 🏫 Quản lý Trường học (Schools)
- Liệt kê, tạo, cập nhật, xóa trường học
- Lọc theo cấp độ (mầm non, tiểu học, THCS, THPT)
- Lọc theo quận
- Thống kê trường học

### 🎯 Quản lý Tiện ích (Amenities)
- Liệt kê, tạo, cập nhật, xóa tiện ích
- Liên kết tiện ích với BĐS (Gym, Hồ bơi, Bãi đỗ xe, v.v.)
- Tìm kiếm theo tên hoặc mã

### 🔗 Mối liên hệ
- Mỗi BĐS có thể có nhiều tiện ích
- Mỗi BĐS có thể liên kết với các trường học gần đó (kèm khoảng cách)
- Mỗi trường học có thể liên kết với nhiều BĐS

## 📋 Yêu cầu

- **PHP**: 8.3 hoặc cao hơn
- **Composer**: Phiên bản mới nhất
- **MySQL**: 8.0 hoặc MariaDB 10.3+
- **Node.js**: (Tuỳ chọn, chỉ cần cho Frontend)

## 🚀 Cài đặt

### 1. Clone Repository
```bash
cd estateAPI
```

### 2. Cài đặt Dependencies
```bash
composer install
npm install  # Nếu cần Frontend assets
```

### 3. Tạo File .env
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Cấu hình Database
Chỉnh sửa file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=estate_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

Tạo database:
```bash
mysql -u root -p -e "CREATE DATABASE estate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 5. Chạy Migrations
```bash
php artisan migrate
```

### 6. Seed Dữ liệu Mẫu
```bash
php artisan db:seed
```

Lệnh này sẽ tạo:
- 10 loại tiện ích (Gym, Hồ bơi, Bãi đỗ xe, v.v.)
- 8 trường học mẫu
- 5 bất động sản mẫu

### 7. Chạy Development Server
```bash
# Cách 1: Sử dụng artisan serve
php artisan serve

# Cách 2: Sử dụng laravel dev (nhanh hơn)
php artisan dev
```

API sẽ chạy tại: **http://localhost:8000/api/v1**

## 📚 API Endpoints

Xem chi tiết đầy đủ tại file [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)

### Estates (Bất động sản)
```
GET    /estates              - Lấy danh sách
POST   /estates              - Tạo mới
GET    /estates/{id}         - Chi tiết
PUT    /estates/{id}         - Cập nhật
DELETE /estates/{id}         - Xóa
GET    /estates/stats/overview - Thống kê
```

### Schools (Trường học)
```
GET    /schools              - Lấy danh sách
POST   /schools              - Tạo mới
GET    /schools/{id}         - Chi tiết
PUT    /schools/{id}         - Cập nhật
DELETE /schools/{id}         - Xóa
GET    /schools/stats/overview - Thống kê
```

### Amenities (Tiện ích)
```
GET    /amenities            - Lấy danh sách
POST   /amenities            - Tạo mới
GET    /amenities/{id}       - Chi tiết
PUT    /amenities/{id}       - Cập nhật
DELETE /amenities/{id}       - Xóa
```

## 🧪 Kiểm Thử API

### Sử dụng cURL

**Lấy danh sách BĐS:**
```bash
curl http://localhost:8000/api/v1/estates?property_type=apartment&per_page=10
```

**Tạo BĐS mới:**
```bash
curl -X POST http://localhost:8000/api/v1/estates \
  -H "Content-Type: application/json" \
  -d '{
    "code": "EST006",
    "title": "Apartment 1",
    "property_type": "apartment",
    "district": "Hoan Kiem",
    "address": "123 Test Street",
    "price_vnd": 1500000000,
    "area_m2": 65.0,
    "bedrooms": 1,
    "bathrooms": 1,
    "status": "available",
    "legal_status": "Full ownership",
    "listed_at": "2024-11-25"
  }'
```

**Cập nhật BĐS:**
```bash
curl -X PUT http://localhost:8000/api/v1/estates/1 \
  -H "Content-Type: application/json" \
  -d '{
    "status": "reserved",
    "price_vnd": 1400000000
  }'
```

**Xóa BĐS:**
```bash
curl -X DELETE http://localhost:8000/api/v1/estates/1
```

### Sử dụng Postman
1. Import collection từ file [postman_collection.json](./postman_collection.json) (nếu có)
2. Hoặc tạo requests theo endpoints trong tài liệu

### Sử dụng Thunder Client (VS Code Extension)
1. Cài đặt extension Thunder Client
2. Tạo requests mới trong VS Code

## 📊 Cấu trúc Database

```
estates
├── id (BIGINT PRIMARY KEY)
├── code (VARCHAR UNIQUE)
├── title, address, description
├── property_type (apartment|house|townhouse|villa)
├── price_vnd, area_m2
├── bedrooms, bathrooms
├── status (available|reserved|sold)
├── location (latitude, longitude)
└── listed_at (DATE)

schools
├── id (BIGINT PRIMARY KEY)
├── name
├── level (preschool|primary|secondary|high)
├── district
└── location (latitude, longitude)

amenities
├── id (BIGINT PRIMARY KEY)
├── code (UNIQUE)
└── name

estate_amenities (Junction Table)
├── estate_id (FK → estates)
└── amenity_id (FK → amenities)

estate_schools (Junction Table)
├── estate_id (FK → estates)
├── school_id (FK → schools)
└── distance_km
```

## 🔍 Các Query Hữu ích

### Tìm căn hộ trong khoảng giá
```
GET /estates?property_type=apartment&min_price=1000000000&max_price=3000000000
```

### Tìm BĐS gần vị trí
```
GET /estates?latitude=21.0285&longitude=105.8542&radius=2
```

### Tìm trường học cấp 1 ở Hoàn Kiếm
```
GET /schools?level=primary&district=Hoàn Kiếm
```

### Thống kê thị trường
```
GET /estates/stats/overview
GET /schools/stats/overview
```

## 🛠️ Troubleshooting

### Lỗi: "SQLSTATE[HY000]: General error: 1 no such table: estates"
Chạy migrations:
```bash
php artisan migrate
```

### Lỗi: "No application encryption key has been defined"
Tạo key:
```bash
php artisan key:generate
```

### Lỗi: "SQLSTATE[HY000] [1045] Access denied for user"
Kiểm tra database credentials trong `.env`

### Database quá chậm?
Chạy lệnh optimize:
```bash
php artisan optimize:clear
php artisan config:clear
```

## 📦 Structure

```
estateAPI/
├── app/
│   ├── Http/Controllers/Api/     # API Controllers
│   │   ├── EstateController.php
│   │   ├── SchoolController.php
│   │   └── AmenityController.php
│   └── Models/                   # Eloquent Models
│       ├── Estate.php
│       ├── School.php
│       └── Amenity.php
├── database/
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Data seeders
├── routes/
│   ├── api.php                   # API routes
│   └── web.php
├── API_DOCUMENTATION.md          # API documentation
└── README.md                      # This file
```

## 🔐 Security

Các tính năng bảo mật đã được tích hợp:
- ✅ Validation đầu vào (Request validation)
- ✅ SQL Injection protection (Eloquent ORM)
- ✅ CSRF protection (cần config cho production)
- ✅ Soft deletes (nếu cần)

**Để production ready:**
1. Thêm authentication (JWT hoặc Laravel Passport)
2. Thêm rate limiting
3. Thêm API versioning
4. Bật HTTPS
5. Thêm CORS configuration

## 📝 Mô tả Fields

| Field | Mô tả | Ví dụ |
|-------|-------|-------|
| code | Mã bất động sản (duy nhất) | EST001 |
| property_type | Loại BĐS | apartment, house, villa |
| price_vnd | Giá tiền (Việt Nam Đồng) | 2500000000 |
| area_m2 | Diện tích (mét vuông) | 85.50 |
| status | Trạng thái | available, reserved, sold |
| latitude/longitude | Tọa độ GPS (WGS84) | 21.0285, 105.8542 |
| level (school) | Cấp độ trường | preschool, primary, secondary, high |

## 🚀 Performance Tips

1. Sử dụng pagination (default: 15/page)
2. Sử dụng filters thay vì lấy tất cả dữ liệu
3. Database indexes đã được tạo cho các fields thường xuyên query
4. Sử dụng eager loading (dengan `relationships`)

## 📄 License

MIT License

## 👨‍💻 Support

Nếu gặp vấn đề:
1. Kiểm tra file [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)
2. Chạy `php artisan migrate --refresh` để reset database
3. Kiểm tra PHP version: `php -v`
4. Kiểm tra MySQL connection

---

**Last Updated:** 2024-11-25
**Laravel Version:** 13.17
**PHP Version:** 8.3+
