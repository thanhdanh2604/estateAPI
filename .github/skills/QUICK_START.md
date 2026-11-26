# 🚀 QUICK START - Estate API

## ⚡ 5 Phút Setup

### Bước 1: Cài Composer & Dependencies
```bash
cd E:\www\estateAPI
composer install
npm install
```

### Bước 2: Cấu hình Environment
```bash
cp .env.example .env
php artisan key:generate
```

**Chỉnh sửa `.env` - Database section:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=estate_db
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### Bước 3: Tạo Database
```bash
# Tại MySQL command line hoặc tools
CREATE DATABASE estate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Bước 4: Migrations & Seeding
```bash
php artisan migrate
php artisan db:seed
```

### Bước 5: Chạy Development Server
```bash
php artisan serve
```

✅ API sẽ chạy tại: **http://localhost:8000/api/v1**

---

## 🧪 Test API (Chọn 1 trong 3 cách)

### Cách 1: cURL
```bash
# Lấy danh sách bất động sản
curl http://localhost:8000/api/v1/estates?per_page=5

# Tạo bất động sản mới
curl -X POST http://localhost:8000/api/v1/estates \
  -H "Content-Type: application/json" \
  -d '{
    "code": "NEW001",
    "title": "Apartment Test",
    "property_type": "apartment",
    "district": "Hoan Kiem",
    "address": "123 Test",
    "price_vnd": 1500000000,
    "area_m2": 65,
    "bedrooms": 1,
    "bathrooms": 1,
    "status": "available",
    "legal_status": "Full ownership",
    "listed_at": "2024-11-25"
  }'
```

### Cách 2: Postman
1. Download/mở Postman
2. Click: `File` → `Import`
3. Import file: `postman_collection.json` từ project
4. Test các endpoints

### Cách 3: Thunder Client (VS Code)
1. Cài extension: Thunder Client
2. Click Thunder Client icon
3. Tạo request mới
4. Paste URL: `http://localhost:8000/api/v1/estates`

---

## 📝 API Endpoints

| Method | Endpoint | Mô tả |
|--------|----------|-------|
| GET | `/estates` | Danh sách BĐS |
| GET | `/estates/1` | Chi tiết BĐS ID=1 |
| POST | `/estates` | Tạo BĐS mới |
| PUT | `/estates/1` | Cập nhật BĐS |
| DELETE | `/estates/1` | Xóa BĐS |
| GET | `/estates/stats/overview` | Thống kê |
| GET | `/schools` | Danh sách trường |
| POST | `/schools` | Tạo trường mới |
| GET | `/amenities` | Danh sách tiện ích |
| POST | `/amenities` | Tạo tiện ích mới |

---

## 🔍 Các Query Hữu Ích

```bash
# Lọc căn hộ
?property_type=apartment

# Lọc quận Hoàn Kiếm
?district=Hoan Kiem

# Lọc theo giá (1-5 tỷ)
?min_price=1000000000&max_price=5000000000

# Tìm kiếm từ khóa
?search=apartment

# Tìm gần vị trí (5km bán kính)
?latitude=21.0285&longitude=105.8542&radius=5

# Sắp xếp theo giá tăng dần
?sort_by=price_vnd&sort_order=asc

# Phân trang
?per_page=20&page=2

# Kết hợp nhiều filter
?property_type=apartment&district=Hoan Kiem&min_price=1000000000&max_price=5000000000&per_page=10
```

---

## 🛠️ Lệnh Thường Dùng

```bash
# Reset database (xóa tất cả dữ liệu)
php artisan migrate:refresh --seed

# Chạy lại migrations
php artisan migrate

# Seed dữ liệu mẫu
php artisan db:seed

# Clear cache
php artisan optimize:clear

# Check database connection
php artisan tinker
# Rồi chạy: DB::connection()->getPDO();

# Xem tất cả routes
php artisan route:list --path=api
```

---

## ❌ Troubleshooting

| Vấn đề | Giải pháp |
|--------|----------|
| "no such table" | Chạy: `php artisan migrate` |
| "No encryption key" | Chạy: `php artisan key:generate` |
| "Access denied (database)" | Kiểm tra credentials trong `.env` |
| "Port 8000 already in use" | `php artisan serve --port=8001` |
| "Class not found" | `composer dump-autoload` |

---

## 📚 Tài Liệu

- 📄 `API_DOCUMENTATION.md` - Tài liệu API chi tiết
- 📄 `SETUP.md` - Hướng dẫn cài đặt đầy đủ
- 📄 `PROJECT_SUMMARY.md` - Tóm tắt dự án

---

## 💾 Database Schema

```
Estates (5 mẫu)
├─ ID, Code, Title, Type, District, Address
├─ Price, Area, Bedrooms, Bathrooms, Status
├─ Location (Lat/Lng), Listed Date
└─ Relationships: Amenities & Schools

Schools (8 mẫu)
├─ ID, Name, Level, District
└─ Location (Lat/Lng)

Amenities (10 mẫu)
├─ ID, Code, Name
└─ Linked to Estates

Junction Tables:
├─ estate_amenities (estate_id, amenity_id)
└─ estate_schools (estate_id, school_id, distance_km)
```

---

## 🎓 Học Thêm

Các concepts sử dụng:
- **Laravel 13** - PHP Framework
- **Eloquent ORM** - Database queries
- **REST API** - Architecture
- **MySQL** - Database
- **Validation** - Form validation

---

## ✅ Checklist Cài Đặt

- [ ] Clone/mở project
- [ ] Chạy `composer install`
- [ ] Copy `.env.example` → `.env`
- [ ] Tạo database
- [ ] Update `.env` database credentials
- [ ] Chạy `php artisan migrate`
- [ ] Chạy `php artisan db:seed`
- [ ] Chạy `php artisan serve`
- [ ] Test API tại `http://localhost:8000/api/v1/estates`
- [ ] Dùng Postman/cURL/Thunder Client để test

---

🎉 **Bạn đã sẵn sàng!** Hãy bắt đầu với API!

**Hỏi gì liên hệ documentation hoặc tham khảo file `API_DOCUMENTATION.md`**
