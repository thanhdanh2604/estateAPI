# Estate API - Tóm Tắt Dự Án

## 📋 Các File và Thư Mục Chính

```
estateAPI/
│
├── 📄 API_DOCUMENTATION.md        ✅ Tài liệu API chi tiết
├── 📄 SETUP.md                    ✅ Hướng dẫn cài đặt
├── 📄 postman_collection.json     ✅ Collection Postman (import để test)
│
├── 🗂️ app/
│   ├── Http/Controllers/Api/
│   │   ├── EstateController.php       ✅ Quản lý bất động sản
│   │   ├── SchoolController.php       ✅ Quản lý trường học
│   │   └── AmenityController.php      ✅ Quản lý tiện ích
│   │
│   └── Models/
│       ├── Estate.php                 ✅ Model bất động sản
│       ├── School.php                 ✅ Model trường học
│       └── Amenity.php                ✅ Model tiện ích
│
├── 🗂️ database/
│   ├── migrations/
│   │   ├── 2024_11_25_create_estates_table.php           ✅
│   │   ├── 2024_11_25_create_schools_table.php           ✅
│   │   ├── 2024_11_25_create_amenities_table.php         ✅
│   │   ├── 2024_11_25_create_estate_amenities_table.php  ✅
│   │   └── 2024_11_25_create_estate_schools_table.php    ✅
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php         ✅ Main seeder
│       ├── AmenitySeeder.php          ✅ Dữ liệu mẫu tiện ích
│       ├── SchoolSeeder.php           ✅ Dữ liệu mẫu trường học
│       └── EstateSeeder.php           ✅ Dữ liệu mẫu bất động sản
│
└── 🗂️ routes/
    └── api.php                        ✅ API routes
```

## 🎯 Các Endpoint API

### BASE URL: `http://localhost:8000/api/v1`

#### Estates (Bất động sản)
```
GET    /estates                    - Lấy danh sách
POST   /estates                    - Tạo mới
GET    /estates/{id}               - Chi tiết
PUT    /estates/{id}               - Cập nhật
DELETE /estates/{id}               - Xóa
GET    /estates/stats/overview     - Thống kê
```

#### Schools (Trường học)
```
GET    /schools                    - Lấy danh sách
POST   /schools                    - Tạo mới
GET    /schools/{id}               - Chi tiết
PUT    /schools/{id}               - Cập nhật
DELETE /schools/{id}               - Xóa
GET    /schools/stats/overview     - Thống kê
```

#### Amenities (Tiện ích)
```
GET    /amenities                  - Lấy danh sách
POST   /amenities                  - Tạo mới
GET    /amenities/{id}             - Chi tiết
PUT    /amenities/{id}             - Cập nhật
DELETE /amenities/{id}             - Xóa
```

## 🚀 Hướng Dẫn Nhanh

### 1. Cài Đặt
```bash
# Cài đặt dependencies
composer install
npm install

# Cấu hình .env
cp .env.example .env
php artisan key:generate

# Tạo database
mysql -u root -p -e "CREATE DATABASE estate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Cấu hình trong .env:
# DB_DATABASE=estate_db
# DB_USERNAME=root
# DB_PASSWORD=...

# Chạy migrations
php artisan migrate

# Seed dữ liệu mẫu
php artisan db:seed
```

### 2. Chạy API
```bash
php artisan serve
# Hoặc: php artisan dev (nhanh hơn)
```

### 3. Test API
```bash
# Lấy danh sách bất động sản
curl http://localhost:8000/api/v1/estates?per_page=10

# Tạo bất động sản mới
curl -X POST http://localhost:8000/api/v1/estates \
  -H "Content-Type: application/json" \
  -d '{
    "code": "EST006",
    "title": "New Apartment",
    "property_type": "apartment",
    "district": "Hoan Kiem",
    "address": "123 Test St",
    "price_vnd": 1500000000,
    "area_m2": 65,
    "bedrooms": 1,
    "bathrooms": 1,
    "status": "available",
    "legal_status": "Full ownership",
    "listed_at": "2024-11-25"
  }'
```

## 💡 Các Tính Năng Chính

### 1. Lọc Bất Động Sản
- Theo loại: `?property_type=apartment`
- Theo quận: `?district=Hoan Kiem`
- Theo giá: `?min_price=1000000000&max_price=5000000000`
- Theo diện tích: `?min_area=50&max_area=150`
- Theo số phòng: `?bedrooms=2&bathrooms=2`
- Tìm kiếm: `?search=keyword`
- Gần vị trí: `?latitude=21.0285&longitude=105.8542&radius=5`

### 2. Sắp Xếp
- `?sort_by=price_vnd&sort_order=asc` (giá tăng dần)
- `?sort_by=area_m2&sort_order=desc` (diện tích giảm dần)
- Mặc định: `sort_by=listed_at&sort_order=desc`

### 3. Phân Trang
- `?per_page=15` (mặc định)
- `?per_page=50` (nhiều hơn)

### 4. Thống Kê
- Tổng số BĐS, số từng trạng thái
- Phân bố theo loại BĐS
- Phân bố theo quận
- Giá trung bình, diện tích trung bình

## 📊 Cấu Trúc Database

### Tables
1. **estates** (Bất động sản)
   - 15 cột chính
   - 7 indexes để tối ưu query

2. **schools** (Trường học)
   - 5 cột chính
   - 3 indexes

3. **amenities** (Tiện ích)
   - 3 cột chính

4. **estate_amenities** (Junction Table)
   - Liên kết nhiều-nhiều giữa estates và amenities

5. **estate_schools** (Junction Table)
   - Liên kết nhiều-nhiều giữa estates và schools
   - Lưu khoảng cách (distance_km)

## 🔧 Validations

### Estate
- `code`: Bắt buộc, duy nhất, max 20 ký tự
- `title`: Bắt buộc, max 255 ký tự
- `property_type`: apartment|house|townhouse|villa
- `price_vnd`: Bắt buộc, > 0
- `area_m2`: Bắt buộc, > 0.01
- `bedrooms, bathrooms`: >= 0
- `status`: available|reserved|sold
- `latitude/longitude`: -90 đến 90, -180 đến 180
- `listed_at`: Định dạng date

### School
- `name`: Bắt buộc, max 255 ký tự
- `level`: preschool|primary|secondary|high
- `district`: Bắt buộc, max 100 ký tự
- `latitude/longitude`: Bắt buộc

### Amenity
- `code`: Bắt buộc, duy nhất, max 50 ký tự
- `name`: Bắt buộc, max 100 ký tự

## 📈 Dữ Liệu Mẫu (Seeded)

### Amenities (10 cái)
Gym, Hồ bơi, Bãi đỗ xe, Thư viện, Sân chơi, 24/7 Security, BBQ Area, Vườn, Thang máy, WiFi

### Schools (8 cái)
- 2 Mầm non (preschool)
- 3 Tiểu học (primary)
- 2 THCS (secondary)
- 1 THPT (high)
Tại các quận: Hoàn Kiếm, Ba Đình, Đống Đa

### Estates (5 cái)
- 2 Căn hộ (apartment)
- 1 Biệt thự (villa)
- 1 Nhà phố (house)
- 1 Townhouse
Tại các quận: Hoàn Kiếm, Ba Đình, Đống Đa, Quận 7

## ✨ Tính Năng Nâng Cao

### Relationships
```php
$estate->amenities();      // Danh sách tiện ích
$estate->schools();        // Danh sách trường học gần
$school->estates();        // Danh sách BĐS gần trường
$amenity->estates();       // Danh sách BĐS có tiện ích này
```

### Scopes (Query Helpers)
```php
Estate::byStatus('available')
Estate::byPropertyType('apartment')
Estate::byDistrict('Hoan Kiem')
Estate::priceRange(1e9, 5e9)
Estate::areaRange(50, 150)
Estate::nearby(21.0285, 105.8542, 5)

School::byLevel('primary')
School::byDistrict('Hoan Kiem')
```

## 🔐 Notes Bảo Mật

- Validation đầu vào tất cả requests
- SQL Injection protection (Eloquent ORM)
- Unique constraints trên code
- Foreign key constraints
- Soft delete support (nếu cần)

**Để production ready cần thêm:**
- Authentication (JWT/OAuth)
- Rate limiting
- CORS configuration
- API versioning
- Error logging

## 📞 Hỗ Trợ

Xem thêm:
- `API_DOCUMENTATION.md` - Tài liệu chi tiết các endpoint
- `SETUP.md` - Hướng dẫn cài đặt chi tiết
- `postman_collection.json` - Import vào Postman để test

---

✅ **API hoàn toàn sẵn sàng để sử dụng!**
