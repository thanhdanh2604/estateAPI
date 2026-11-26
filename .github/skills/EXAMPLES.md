# 📖 API Examples - Ví Dụ Thực Tế

## 1️⃣ Estates (Bất động sản)

### Lấy danh sách tất cả bất động sản
```bash
GET /estates
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "code": "EST001",
      "title": "Căn hộ cao cấp trung tâm thành phố",
      "property_type": "apartment",
      "district": "Hoàn Kiếm",
      "price_vnd": 2500000000,
      "area_m2": 85.5,
      "bedrooms": 2,
      "bathrooms": 2,
      "status": "available"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "total": 5, "per_page": 15 }
}
```

---

### Tìm căn hộ trong khoảng giá
```bash
GET /estates?property_type=apartment&min_price=1000000000&max_price=3000000000
```

---

### Tìm bất động sản gần vị trí
```bash
# Tìm BĐS trong vòng 2km từ Trần Hưng Đạo, Hà Nội
GET /estates?latitude=21.0285&longitude=105.8542&radius=2
```

---

### Tìm kiếm theo từ khóa
```bash
GET /estates?search=apartment
```

---

### Lấy thông tin chi tiết một bất động sản
```bash
GET /estates/1
```

**Response:**
```json
{
  "id": 1,
  "code": "EST001",
  "title": "Căn hộ cao cấp trung tâm thành phố",
  "property_type": "apartment",
  "district": "Hoàn Kiếm",
  "address": "123 Trần Hưng Đạo, Hoàn Kiếm, Hà Nội",
  "price_vnd": 2500000000,
  "area_m2": 85.5,
  "bedrooms": 2,
  "bathrooms": 2,
  "status": "available",
  "legal_status": "Full ownership",
  "direction": "East",
  "furnishing": "Full",
  "latitude": 21.0285,
  "longitude": 105.8542,
  "description": "Căn hộ hiện đại với đầy đủ tiện ích...",
  "listed_at": "2024-11-20",
  "amenities": [
    {"id": 1, "code": "gym", "name": "Gym"},
    {"id": 2, "code": "pool", "name": "Swimming Pool"},
    {"id": 3, "code": "parking", "name": "Parking"}
  ],
  "schools": [
    {
      "id": 1,
      "name": "Trường Tiểu Học Trần Hưng Đạo",
      "level": "primary",
      "district": "Hoàn Kiếm",
      "pivot": {"distance_km": 0.5}
    }
  ]
}
```

---

### Tạo bất động sản mới
```bash
POST /estates
Content-Type: application/json

{
  "code": "EST010",
  "title": "Biệt thự đẹp tại Thảo Điền",
  "property_type": "villa",
  "district": "Quận 2",
  "address": "100 Ngô Nước, Thảo Điền, Quận 2",
  "price_vnd": 25000000000,
  "area_m2": 300.00,
  "bedrooms": 5,
  "bathrooms": 4,
  "status": "available",
  "legal_status": "Full ownership",
  "direction": "South",
  "furnishing": "Full",
  "latitude": 21.0150,
  "longitude": 105.7300,
  "description": "Biệt thự sang trọng, thiết kế hiện đại, có hồ bơi riêng",
  "listed_at": "2024-11-25",
  "amenity_ids": [2, 7, 8],
  "schools": [
    {"id": 2, "distance_km": 1.5},
    {"id": 6, "distance_km": 2.0}
  ]
}
```

**Response:** `201 Created`
```json
{
  "id": 6,
  "code": "EST010",
  "title": "Biệt thự đẹp tại Thảo Điền",
  ...
}
```

---

### Cập nhật bất động sản
```bash
PUT /estates/1
Content-Type: application/json

{
  "status": "reserved",
  "price_vnd": 2400000000
}
```

---

### Xóa bất động sản
```bash
DELETE /estates/1
```

**Response:**
```json
{"message": "Estate deleted successfully"}
```

---

### Thống kê bất động sản
```bash
GET /estates/stats/overview
```

**Response:**
```json
{
  "total_estates": 5,
  "available": 3,
  "reserved": 1,
  "sold": 1,
  "by_property_type": [
    {"property_type": "apartment", "count": 2},
    {"property_type": "villa", "count": 1},
    {"property_type": "house", "count": 1},
    {"property_type": "townhouse", "count": 1}
  ],
  "by_district": [
    {"district": "Hoàn Kiếm", "count": 2},
    {"district": "Ba Đình", "count": 1},
    {"district": "Đống Đa", "count": 1},
    {"district": "Quận 7", "count": 1}
  ],
  "average_price": 5340000000,
  "average_area": 125.1
}
```

---

## 2️⃣ Schools (Trường học)

### Lấy danh sách trường học
```bash
GET /schools
```

---

### Lọc trường tiểu học ở Hoàn Kiếm
```bash
GET /schools?level=primary&district=Hoàn Kiếm
```

---

### Lấy chi tiết trường học
```bash
GET /schools/1
```

**Response:**
```json
{
  "id": 1,
  "name": "Trường Tiểu Học Trần Hưng Đạo",
  "level": "primary",
  "district": "Hoàn Kiếm",
  "latitude": 21.0285,
  "longitude": 105.8542,
  "estates": [
    {
      "id": 1,
      "code": "EST001",
      "title": "Căn hộ cao cấp...",
      "pivot": {"distance_km": 0.5}
    }
  ]
}
```

---

### Tạo trường học
```bash
POST /schools
Content-Type: application/json

{
  "name": "Trường THPT Ngôn Nga",
  "level": "high",
  "district": "Thanh Xuân",
  "latitude": 21.0050,
  "longitude": 105.8550
}
```

---

### Cập nhật trường học
```bash
PUT /schools/1
Content-Type: application/json

{
  "name": "Trường Tiểu Học Trần Hưng Đạo (Mới)"
}
```

---

### Xóa trường học
```bash
DELETE /schools/1
```

---

### Thống kê trường học
```bash
GET /schools/stats/overview
```

**Response:**
```json
{
  "total_schools": 8,
  "by_level": [
    {"level": "preschool", "count": 1},
    {"level": "primary", "count": 3},
    {"level": "secondary", "count": 2},
    {"level": "high", "count": 2}
  ],
  "by_district": [
    {"district": "Hoàn Kiếm", "count": 2},
    {"district": "Ba Đình", "count": 2},
    {"district": "Đống Đa", "count": 3},
    {"district": "Quận 7", "count": 1}
  ]
}
```

---

## 3️⃣ Amenities (Tiện ích)

### Lấy danh sách tiện ích
```bash
GET /amenities
```

---

### Tìm tiện ích theo tên
```bash
GET /amenities?search=gym
```

---

### Lấy chi tiết tiện ích
```bash
GET /amenities/1
```

**Response:**
```json
{
  "id": 1,
  "code": "gym",
  "name": "Gym",
  "estates": [
    {
      "id": 1,
      "code": "EST001",
      "title": "Căn hộ cao cấp..."
    }
  ]
}
```

---

### Tạo tiện ích mới
```bash
POST /amenities
Content-Type: application/json

{
  "code": "garden_cafe",
  "name": "Garden Cafe"
}
```

---

### Cập nhật tiện ích
```bash
PUT /amenities/1
Content-Type: application/json

{
  "name": "Fitness Center"
}
```

---

### Xóa tiện ích
```bash
DELETE /amenities/1
```

---

## 🔄 Các Trường Hợp Sử Dụng Thực Tế

### Case 1: Khách hàng tìm căn hộ 2 phòng ngủ trong khoảng giá
```bash
GET /estates?property_type=apartment&bedrooms=2&min_price=1000000000&max_price=3000000000&sort_by=price_vnd&sort_order=asc
```

---

### Case 2: Lấy tất cả BĐS gần một trường học
```bash
# Trước tiên, lấy tọa độ trường học
GET /schools/1

# Rồi tìm BĐS gần trường (theo tọa độ)
GET /estates?latitude=21.0285&longitude=105.8542&radius=1
```

---

### Case 3: Lấy BĐS và thông tin tiện ích + trường học gần
```bash
GET /estates/1

# Response sẽ bao gồm:
# - Thông tin BĐS
# - Danh sách tiện ích
# - Danh sách trường học + khoảng cách
```

---

### Case 4: Thống kê thị trường bất động sản
```bash
GET /estates/stats/overview

# Dữ liệu:
# - Tổng BĐS
# - Phân bố theo trạng thái (available/reserved/sold)
# - Phân bố theo loại (apartment/house/villa/townhouse)
# - Phân bố theo quận
# - Giá trung bình
# - Diện tích trung bình
```

---

### Case 5: Dashboard thống kê trường học
```bash
GET /schools/stats/overview

# Dữ liệu:
# - Tổng trường học
# - Phân bố theo cấp
# - Phân bố theo quận
```

---

## 🧪 cURL Commands Chạy Ngay

```bash
# 1. Lấy danh sách
curl -s http://localhost:8000/api/v1/estates | json_pp

# 2. Tạo BĐS mới
curl -X POST http://localhost:8000/api/v1/estates \
  -H "Content-Type: application/json" \
  -d '{
    "code":"NEW001","title":"Apartment","property_type":"apartment",
    "district":"Hoan Kiem","address":"123 Test","price_vnd":1500000000,
    "area_m2":65,"bedrooms":1,"bathrooms":1,"status":"available",
    "legal_status":"Full ownership","listed_at":"2024-11-25"
  }'

# 3. Lấy chi tiết
curl -s http://localhost:8000/api/v1/estates/1 | json_pp

# 4. Cập nhật
curl -X PUT http://localhost:8000/api/v1/estates/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"reserved"}'

# 5. Thống kê
curl -s http://localhost:8000/api/v1/estates/stats/overview | json_pp
```

---

**Ghi chú:** Thay `json_pp` bằng `python -m json.tool` nếu dùng Linux/Mac
