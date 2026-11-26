-- Synthetic real-estate dataset for the AI-Enabled Software Engineer course
-- MySQL 8.0+ / MariaDB compatible demo data. All listings, prices, schools and coordinates are fictional.
-- Import this file into your estate_ai database using phpMyAdmin or MySQL client.

BEGIN;

DROP TABLE IF EXISTS estate_schools;
DROP TABLE IF EXISTS estate_amenities;
DROP TABLE IF EXISTS amenities;
DROP TABLE IF EXISTS schools;
DROP TABLE IF EXISTS estates;

CREATE TABLE estates (
    id BIGINT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    property_type VARCHAR(30) NOT NULL CHECK (property_type IN ('apartment','house','townhouse','villa')),
    district VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    price_vnd BIGINT NOT NULL CHECK (price_vnd > 0),
    area_m2 NUMERIC(8,2) NOT NULL CHECK (area_m2 > 0),
    bedrooms SMALLINT NOT NULL CHECK (bedrooms >= 0),
    bathrooms SMALLINT NOT NULL CHECK (bathrooms >= 0),
    status VARCHAR(20) NOT NULL CHECK (status IN ('available','reserved','sold')),
    legal_status VARCHAR(30) NOT NULL,
    direction VARCHAR(30),
    furnishing VARCHAR(20),
    latitude NUMERIC(10,7),
    longitude NUMERIC(10,7),
    description TEXT,
    listed_at DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE schools (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    level VARCHAR(20) NOT NULL CHECK (level IN ('preschool','primary','secondary','high')),
    district VARCHAR(100) NOT NULL,
    latitude NUMERIC(10,7) NOT NULL,
    longitude NUMERIC(10,7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE amenities (
    id BIGINT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE estate_amenities (
    estate_id BIGINT NOT NULL REFERENCES estates(id) ON DELETE CASCADE,
    amenity_id BIGINT NOT NULL REFERENCES amenities(id),
    PRIMARY KEY (estate_id, amenity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE estate_schools (
    estate_id BIGINT NOT NULL REFERENCES estates(id) ON DELETE CASCADE,
    school_id BIGINT NOT NULL REFERENCES schools(id),
    distance_km NUMERIC(5,2) NOT NULL CHECK (distance_km >= 0),
    PRIMARY KEY (estate_id, school_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO estates (
    id, code, title, property_type, district, address, price_vnd, area_m2,
    bedrooms, bathrooms, status, legal_status, direction, furnishing,
    latitude, longitude, description, listed_at
) VALUES
(1, 'EST-0001', 'Căn hộ 4PN tại Quận 1', 'apartment', 'Quận 1', '124 Nguyễn Thị Minh Khai, Quận 1, TP. Hồ Chí Minh', 2400000000, 42, 4, 1, 'available', 'pink_book', 'Đông Nam', 'basic', 10.764363, 106.692149, 'Căn hộ 4PN tại Quận 1, diện tích 42 m2, 4 phòng ngủ, 1 phòng tắm. Khu vực Quận 1, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(2, 'EST-0002', 'Căn hộ 2PN tại Quận 3', 'apartment', 'Quận 3', '111 Cách Mạng Tháng 8, Quận 3, TP. Hồ Chí Minh', 5100000000, 120, 2, 2, 'reserved', 'pink_book', 'Bắc', 'none', 10.778677, 106.692863, 'Căn hộ 2PN tại Quận 3, diện tích 120 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Quận 3, TP. Hồ Chí Minh. Nội thất none. Pháp lý: pink_book.', '2026-01-01'),
(3, 'EST-0003', 'Nhà phố 5PN tại Bình Thạnh', 'house', 'Bình Thạnh', '152 Điện Biên Phủ, Bình Thạnh, TP. Hồ Chí Minh', 11100000000, 180, 5, 2, 'available', 'sale_contract', 'Đông', 'full', 10.807718, 106.705716, 'Nhà phố 5PN tại Bình Thạnh, diện tích 180 m2, 5 phòng ngủ, 2 phòng tắm. Khu vực Bình Thạnh, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(4, 'EST-0004', 'Nhà phố 2PN tại Phú Nhuận', 'townhouse', 'Phú Nhuận', '245 Nguyễn Văn Trỗi, Phú Nhuận, TP. Hồ Chí Minh', 2500000000, 68, 2, 2, 'available', 'waiting', 'Đông', 'none', 10.794036, 106.683087, 'Nhà phố 2PN tại Phú Nhuận, diện tích 68 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Phú Nhuận, TP. Hồ Chí Minh. Nội thất none. Pháp lý: waiting.', '2026-01-01'),
(5, 'EST-0005', 'Biệt thự 5PN tại Thủ Đức', 'villa', 'Thủ Đức', '45 Đặng Văn Bi, Thủ Đức, TP. Hồ Chí Minh', 5600000000, 120, 5, 2, 'available', 'sale_contract', 'Đông', 'full', 10.858796, 106.767123, 'Biệt thự 5PN tại Thủ Đức, diện tích 120 m2, 5 phòng ngủ, 2 phòng tắm. Khu vực Thủ Đức, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(6, 'EST-0006', 'Căn hộ 3PN tại Quận 7', 'apartment', 'Quận 7', '117 Nguyễn Hữu Thọ, Quận 7, TP. Hồ Chí Minh', 3500000000, 55, 3, 2, 'available', 'pink_book', 'Đông Nam', 'none', 10.728875, 106.720094, 'Căn hộ 3PN tại Quận 7, diện tích 55 m2, 3 phòng ngủ, 2 phòng tắm. Khu vực Quận 7, TP. Hồ Chí Minh. Nội thất none. Pháp lý: pink_book.', '2026-01-01'),
(7, 'EST-0007', 'Căn hộ 2PN tại Tân Bình', 'apartment', 'Tân Bình', '127 Cộng Hòa, Tân Bình, TP. Hồ Chí Minh', 3800000000, 62, 2, 2, 'available', 'waiting', 'Nam', 'full', 10.794064, 106.662630, 'Căn hộ 2PN tại Tân Bình, diện tích 62 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Tân Bình, TP. Hồ Chí Minh. Nội thất full. Pháp lý: waiting.', '2026-01-01'),
(8, 'EST-0008', 'Nhà phố 4PN tại Gò Vấp', 'house', 'Gò Vấp', '212 Phan Văn Trị, Gò Vấp, TP. Hồ Chí Minh', 4700000000, 62, 4, 2, 'available', 'sale_contract', 'Tây', 'full', 10.843880, 106.665935, 'Nhà phố 4PN tại Gò Vấp, diện tích 62 m2, 4 phòng ngủ, 2 phòng tắm. Khu vực Gò Vấp, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(9, 'EST-0009', 'Nhà phố 4PN tại Quận 1', 'townhouse', 'Quận 1', '195 Cô Giang, Quận 1, TP. Hồ Chí Minh', 8300000000, 82, 4, 4, 'available', 'waiting', 'Đông', 'full', 10.784266, 106.693568, 'Nhà phố 4PN tại Quận 1, diện tích 82 m2, 4 phòng ngủ, 4 phòng tắm. Khu vực Quận 1, TP. Hồ Chí Minh. Nội thất full. Pháp lý: waiting.', '2026-01-01'),
(10, 'EST-0010', 'Biệt thự 2PN tại Quận 3', 'villa', 'Quận 3', '205 Nam Kỳ Khởi Nghĩa, Quận 3, TP. Hồ Chí Minh', 8200000000, 120, 2, 2, 'reserved', 'sale_contract', 'Đông Nam', 'full', 10.788327, 106.674749, 'Biệt thự 2PN tại Quận 3, diện tích 120 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Quận 3, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(11, 'EST-0011', 'Căn hộ 3PN tại Bình Thạnh', 'apartment', 'Bình Thạnh', '160 Nguyễn Gia Trí, Bình Thạnh, TP. Hồ Chí Minh', 9100000000, 145, 3, 2, 'available', 'waiting', 'Đông', 'none', 10.819620, 106.703421, 'Căn hộ 3PN tại Bình Thạnh, diện tích 145 m2, 3 phòng ngủ, 2 phòng tắm. Khu vực Bình Thạnh, TP. Hồ Chí Minh. Nội thất none. Pháp lý: waiting.', '2026-01-01'),
(12, 'EST-0012', 'Căn hộ 3PN tại Phú Nhuận', 'apartment', 'Phú Nhuận', '162 Nguyễn Văn Trỗi, Phú Nhuận, TP. Hồ Chí Minh', 5000000000, 105, 3, 2, 'sold', 'pink_book', 'Tây', 'basic', 10.805300, 106.680945, 'Căn hộ 3PN tại Phú Nhuận, diện tích 105 m2, 3 phòng ngủ, 2 phòng tắm. Khu vực Phú Nhuận, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(13, 'EST-0013', 'Nhà phố 5PN tại Thủ Đức', 'house', 'Thủ Đức', '260 Hoàng Diệu 2, Thủ Đức, TP. Hồ Chí Minh', 3000000000, 42, 5, 4, 'available', 'sale_contract', 'Nam', 'full', 10.839390, 106.779072, 'Nhà phố 5PN tại Thủ Đức, diện tích 42 m2, 5 phòng ngủ, 4 phòng tắm. Khu vực Thủ Đức, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(14, 'EST-0014', 'Nhà phố 1PN tại Quận 7', 'townhouse', 'Quận 7', '399 Nguyễn Thị Thập, Quận 7, TP. Hồ Chí Minh', 17200000000, 180, 1, 1, 'available', 'pink_book', 'Tây Bắc', 'basic', 10.745724, 106.712963, 'Nhà phố 1PN tại Quận 7, diện tích 180 m2, 1 phòng ngủ, 1 phòng tắm. Khu vực Quận 7, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(15, 'EST-0015', 'Biệt thự 3PN tại Tân Bình', 'villa', 'Tân Bình', '396 Trường Chinh, Tân Bình, TP. Hồ Chí Minh', 3900000000, 82, 3, 3, 'available', 'waiting', 'Tây Bắc', 'none', 10.797962, 106.661591, 'Biệt thự 3PN tại Tân Bình, diện tích 82 m2, 3 phòng ngủ, 3 phòng tắm. Khu vực Tân Bình, TP. Hồ Chí Minh. Nội thất none. Pháp lý: waiting.', '2026-01-01'),
(16, 'EST-0016', 'Căn hộ 3PN tại Gò Vấp', 'apartment', 'Gò Vấp', '183 Quang Trung, Gò Vấp, TP. Hồ Chí Minh', 3400000000, 62, 3, 1, 'sold', 'pink_book', 'Đông Nam', 'full', 10.826173, 106.669988, 'Căn hộ 3PN tại Gò Vấp, diện tích 62 m2, 3 phòng ngủ, 1 phòng tắm. Khu vực Gò Vấp, TP. Hồ Chí Minh. Nội thất full. Pháp lý: pink_book.', '2026-01-01'),
(17, 'EST-0017', 'Căn hộ 1PN tại Quận 1', 'apartment', 'Quận 1', '46 Cô Giang, Quận 1, TP. Hồ Chí Minh', 2100000000, 48, 1, 1, 'available', 'sale_contract', 'Tây Bắc', 'basic', 10.768742, 106.693075, 'Căn hộ 1PN tại Quận 1, diện tích 48 m2, 1 phòng ngủ, 1 phòng tắm. Khu vực Quận 1, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: sale_contract.', '2026-01-01'),
(18, 'EST-0018', 'Nhà phố 3PN tại Quận 3', 'house', 'Quận 3', '218 Nam Kỳ Khởi Nghĩa, Quận 3, TP. Hồ Chí Minh', 7200000000, 90, 3, 3, 'available', 'pink_book', 'Tây Bắc', 'basic', 10.780503, 106.681866, 'Nhà phố 3PN tại Quận 3, diện tích 90 m2, 3 phòng ngủ, 3 phòng tắm. Khu vực Quận 3, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(19, 'EST-0019', 'Nhà phố 5PN tại Bình Thạnh', 'townhouse', 'Bình Thạnh', '60 Xô Viết Nghệ Tĩnh, Bình Thạnh, TP. Hồ Chí Minh', 11000000000, 145, 5, 1, 'reserved', 'sale_contract', 'Đông', 'full', 10.803198, 106.709971, 'Nhà phố 5PN tại Bình Thạnh, diện tích 145 m2, 5 phòng ngủ, 1 phòng tắm. Khu vực Bình Thạnh, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(20, 'EST-0020', 'Biệt thự 2PN tại Phú Nhuận', 'villa', 'Phú Nhuận', '137 Huỳnh Văn Bánh, Phú Nhuận, TP. Hồ Chí Minh', 2800000000, 55, 2, 2, 'reserved', 'pink_book', 'Đông', 'none', 10.810983, 106.688065, 'Biệt thự 2PN tại Phú Nhuận, diện tích 55 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Phú Nhuận, TP. Hồ Chí Minh. Nội thất none. Pháp lý: pink_book.', '2026-01-01'),
(21, 'EST-0021', 'Căn hộ 1PN tại Thủ Đức', 'apartment', 'Thủ Đức', '256 Hoàng Diệu 2, Thủ Đức, TP. Hồ Chí Minh', 3700000000, 55, 1, 1, 'reserved', 'pink_book', 'Tây', 'basic', 10.838052, 106.767370, 'Căn hộ 1PN tại Thủ Đức, diện tích 55 m2, 1 phòng ngủ, 1 phòng tắm. Khu vực Thủ Đức, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(22, 'EST-0022', 'Căn hộ 5PN tại Quận 7', 'apartment', 'Quận 7', '384 Phú Mỹ Hưng, Quận 7, TP. Hồ Chí Minh', 4600000000, 68, 5, 3, 'reserved', 'pink_book', 'Tây', 'basic', 10.728225, 106.710404, 'Căn hộ 5PN tại Quận 7, diện tích 68 m2, 5 phòng ngủ, 3 phòng tắm. Khu vực Quận 7, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(23, 'EST-0023', 'Nhà phố 4PN tại Tân Bình', 'house', 'Tân Bình', '39 Hoàng Hoa Thám, Tân Bình, TP. Hồ Chí Minh', 3400000000, 42, 4, 4, 'sold', 'waiting', 'Đông Nam', 'none', 10.792778, 106.663059, 'Nhà phố 4PN tại Tân Bình, diện tích 42 m2, 4 phòng ngủ, 4 phòng tắm. Khu vực Tân Bình, TP. Hồ Chí Minh. Nội thất none. Pháp lý: waiting.', '2026-01-01'),
(24, 'EST-0024', 'Nhà phố 1PN tại Gò Vấp', 'townhouse', 'Gò Vấp', '355 Quang Trung, Gò Vấp, TP. Hồ Chí Minh', 3500000000, 48, 1, 1, 'reserved', 'pink_book', 'Đông Nam', 'full', 10.839894, 106.653954, 'Nhà phố 1PN tại Gò Vấp, diện tích 48 m2, 1 phòng ngủ, 1 phòng tắm. Khu vực Gò Vấp, TP. Hồ Chí Minh. Nội thất full. Pháp lý: pink_book.', '2026-01-01'),
(25, 'EST-0025', 'Biệt thự 1PN tại Quận 1', 'villa', 'Quận 1', '277 Trần Hưng Đạo, Quận 1, TP. Hồ Chí Minh', 14700000000, 145, 1, 1, 'available', 'pink_book', 'Tây Bắc', 'none', 10.771140, 106.696275, 'Biệt thự 1PN tại Quận 1, diện tích 145 m2, 1 phòng ngủ, 1 phòng tắm. Khu vực Quận 1, TP. Hồ Chí Minh. Nội thất none. Pháp lý: pink_book.', '2026-01-01'),
(26, 'EST-0026', 'Căn hộ 2PN tại Quận 3', 'apartment', 'Quận 3', '14 Võ Văn Tần, Quận 3, TP. Hồ Chí Minh', 5500000000, 90, 2, 2, 'sold', 'pink_book', 'Đông', 'none', 10.777116, 106.678365, 'Căn hộ 2PN tại Quận 3, diện tích 90 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Quận 3, TP. Hồ Chí Minh. Nội thất none. Pháp lý: pink_book.', '2026-01-01'),
(27, 'EST-0027', 'Căn hộ 2PN tại Bình Thạnh', 'apartment', 'Bình Thạnh', '90 Điện Biên Phủ, Bình Thạnh, TP. Hồ Chí Minh', 4000000000, 62, 2, 1, 'sold', 'sale_contract', 'Đông Nam', 'none', 10.811295, 106.713129, 'Căn hộ 2PN tại Bình Thạnh, diện tích 62 m2, 2 phòng ngủ, 1 phòng tắm. Khu vực Bình Thạnh, TP. Hồ Chí Minh. Nội thất none. Pháp lý: sale_contract.', '2026-01-01'),
(28, 'EST-0028', 'Nhà phố 3PN tại Phú Nhuận', 'house', 'Phú Nhuận', '145 Phan Xích Long, Phú Nhuận, TP. Hồ Chí Minh', 5900000000, 145, 3, 2, 'available', 'pink_book', 'Nam', 'basic', 10.801516, 106.685223, 'Nhà phố 3PN tại Phú Nhuận, diện tích 145 m2, 3 phòng ngủ, 2 phòng tắm. Khu vực Phú Nhuận, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(29, 'EST-0029', 'Nhà phố 2PN tại Thủ Đức', 'townhouse', 'Thủ Đức', '36 Hoàng Diệu 2, Thủ Đức, TP. Hồ Chí Minh', 6900000000, 105, 2, 2, 'reserved', 'sale_contract', 'Đông', 'full', 10.846005, 106.761140, 'Nhà phố 2PN tại Thủ Đức, diện tích 105 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Thủ Đức, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(30, 'EST-0030', 'Biệt thự 2PN tại Quận 7', 'villa', 'Quận 7', '371 Phú Mỹ Hưng, Quận 7, TP. Hồ Chí Minh', 16700000000, 180, 2, 2, 'sold', 'pink_book', 'Đông', 'full', 10.745681, 106.725584, 'Biệt thự 2PN tại Quận 7, diện tích 180 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Quận 7, TP. Hồ Chí Minh. Nội thất full. Pháp lý: pink_book.', '2026-01-01'),
(31, 'EST-0031', 'Căn hộ 2PN tại Tân Bình', 'apartment', 'Tân Bình', '292 Trường Chinh, Tân Bình, TP. Hồ Chí Minh', 2700000000, 42, 2, 2, 'reserved', 'pink_book', 'Đông', 'basic', 10.797752, 106.662394, 'Căn hộ 2PN tại Tân Bình, diện tích 42 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Tân Bình, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: pink_book.', '2026-01-01'),
(32, 'EST-0032', 'Căn hộ 5PN tại Gò Vấp', 'apartment', 'Gò Vấp', '137 Nguyễn Oanh, Gò Vấp, TP. Hồ Chí Minh', 4100000000, 75, 5, 1, 'available', 'waiting', 'Đông Nam', 'none', 10.829709, 106.675317, 'Căn hộ 5PN tại Gò Vấp, diện tích 75 m2, 5 phòng ngủ, 1 phòng tắm. Khu vực Gò Vấp, TP. Hồ Chí Minh. Nội thất none. Pháp lý: waiting.', '2026-01-01'),
(33, 'EST-0033', 'Nhà phố 5PN tại Quận 1', 'house', 'Quận 1', '101 Nguyễn Thị Minh Khai, Quận 1, TP. Hồ Chí Minh', 5000000000, 55, 5, 2, 'reserved', 'pink_book', 'Nam', 'full', 10.782497, 106.692494, 'Nhà phố 5PN tại Quận 1, diện tích 55 m2, 5 phòng ngủ, 2 phòng tắm. Khu vực Quận 1, TP. Hồ Chí Minh. Nội thất full. Pháp lý: pink_book.', '2026-01-01'),
(34, 'EST-0034', 'Nhà phố 5PN tại Quận 3', 'townhouse', 'Quận 3', '245 Võ Văn Tần, Quận 3, TP. Hồ Chí Minh', 7100000000, 90, 5, 1, 'available', 'pink_book', 'Tây', 'full', 10.787841, 106.681563, 'Nhà phố 5PN tại Quận 3, diện tích 90 m2, 5 phòng ngủ, 1 phòng tắm. Khu vực Quận 3, TP. Hồ Chí Minh. Nội thất full. Pháp lý: pink_book.', '2026-01-01'),
(35, 'EST-0035', 'Biệt thự 2PN tại Bình Thạnh', 'villa', 'Bình Thạnh', '270 Xô Viết Nghệ Tĩnh, Bình Thạnh, TP. Hồ Chí Minh', 3800000000, 68, 2, 1, 'sold', 'sale_contract', 'Đông', 'full', 10.819649, 106.703369, 'Biệt thự 2PN tại Bình Thạnh, diện tích 68 m2, 2 phòng ngủ, 1 phòng tắm. Khu vực Bình Thạnh, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(36, 'EST-0036', 'Căn hộ 3PN tại Phú Nhuận', 'apartment', 'Phú Nhuận', '232 Nguyễn Văn Trỗi, Phú Nhuận, TP. Hồ Chí Minh', 2000000000, 42, 3, 2, 'available', 'waiting', 'Đông Nam', 'none', 10.789775, 106.689588, 'Căn hộ 3PN tại Phú Nhuận, diện tích 42 m2, 3 phòng ngủ, 2 phòng tắm. Khu vực Phú Nhuận, TP. Hồ Chí Minh. Nội thất none. Pháp lý: waiting.', '2026-01-01'),
(37, 'EST-0037', 'Căn hộ 2PN tại Thủ Đức', 'apartment', 'Thủ Đức', '276 Võ Văn Ngân, Thủ Đức, TP. Hồ Chí Minh', 2800000000, 42, 2, 2, 'available', 'sale_contract', 'Bắc', 'full', 10.860773, 106.780099, 'Căn hộ 2PN tại Thủ Đức, diện tích 42 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Thủ Đức, TP. Hồ Chí Minh. Nội thất full. Pháp lý: sale_contract.', '2026-01-01'),
(38, 'EST-0038', 'Nhà phố 3PN tại Quận 7', 'house', 'Quận 7', '163 Phú Mỹ Hưng, Quận 7, TP. Hồ Chí Minh', 10400000000, 145, 3, 2, 'available', 'waiting', 'Nam', 'basic', 10.739733, 106.722306, 'Nhà phố 3PN tại Quận 7, diện tích 145 m2, 3 phòng ngủ, 2 phòng tắm. Khu vực Quận 7, TP. Hồ Chí Minh. Nội thất basic. Pháp lý: waiting.', '2026-01-01'),
(39, 'EST-0039', 'Nhà phố 2PN tại Tân Bình', 'townhouse', 'Tân Bình', '393 Trường Chinh, Tân Bình, TP. Hồ Chí Minh', 8500000000, 145, 2, 2, 'sold', 'sale_contract', 'Bắc', 'none', 10.809009, 106.647293, 'Nhà phố 2PN tại Tân Bình, diện tích 145 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Tân Bình, TP. Hồ Chí Minh. Nội thất none. Pháp lý: sale_contract.', '2026-01-01'),
(40, 'EST-0040', 'Biệt thự 2PN tại Gò Vấp', 'villa', 'Gò Vấp', '174 Nguyễn Oanh, Gò Vấp, TP. Hồ Chí Minh', 8700000000, 120, 2, 2, 'reserved', 'waiting', 'Tây Bắc', 'full', 10.838268, 106.672050, 'Biệt thự 2PN tại Gò Vấp, diện tích 120 m2, 2 phòng ngủ, 2 phòng tắm. Khu vực Gò Vấp, TP. Hồ Chí Minh. Nội thất full. Pháp lý: waiting.', '2026-01-01');

INSERT INTO schools (id, name, level, district, latitude, longitude) VALUES
(1, 'Trường Tiểu học Nguyễn Bỉnh Khiêm', 'primary', 'Quận 1', 10.7802, 106.7001),
(2, 'Trường Tiểu học Lương Định Của', 'primary', 'Quận 3', 10.7831, 106.6892),
(3, 'Trường THCS Lê Văn Tám', 'secondary', 'Bình Thạnh', 10.805, 106.7105),
(4, 'Trường Tiểu học Đặng Văn Ngữ', 'primary', 'Phú Nhuận', 10.7982, 106.6781),
(5, 'Trường THPT Thủ Đức', 'high', 'Thủ Đức', 10.8505, 106.761),
(6, 'Trường Tiểu học Phú Mỹ', 'primary', 'Quận 7', 10.729, 106.718),
(7, 'Trường THCS Nguyễn Gia Thiều', 'secondary', 'Tân Bình', 10.7985, 106.655),
(8, 'Trường Tiểu học An Hội', 'primary', 'Gò Vấp', 10.84, 106.666),
(9, 'Trường Mầm non Tuổi Thơ', 'preschool', 'Bình Thạnh', 10.812, 106.705),
(10, 'Trường Tiểu học Bến Thành', 'primary', 'Quận 1', 10.772, 106.696),
(11, 'Trường THCS Nguyễn Du', 'secondary', 'Quận 1', 10.776, 106.704),
(12, 'Trường Mầm non Hoa Sen', 'preschool', 'Quận 7', 10.738, 106.725);

INSERT INTO amenities (id, code, name) VALUES
(1, 'swimming_pool', 'Hồ bơi'),
(2, 'gym', 'Phòng gym'),
(3, 'parking', 'Chỗ đậu xe'),
(4, 'balcony', 'Ban công'),
(5, 'security', 'Bảo vệ 24/7'),
(6, 'elevator', 'Thang máy'),
(7, 'garden', 'Sân vườn'),
(8, 'near_park', 'Gần công viên');

INSERT INTO estate_amenities (estate_id, amenity_id) VALUES
(1, 2),
(1, 3),
(1, 5),
(2, 2),
(2, 7),
(2, 8),
(2, 3),
(3, 4),
(3, 2),
(3, 1),
(4, 4),
(4, 8),
(5, 8),
(5, 4),
(6, 7),
(6, 4),
(6, 8),
(7, 3),
(7, 6),
(7, 7),
(8, 2),
(8, 7),
(9, 4),
(9, 2),
(9, 6),
(9, 5),
(9, 8),
(10, 4),
(10, 7),
(11, 8),
(11, 2),
(12, 6),
(12, 7),
(12, 4),
(12, 5),
(12, 8),
(13, 3),
(13, 6),
(13, 4),
(13, 7),
(13, 8),
(14, 5),
(14, 7),
(14, 8),
(15, 4),
(15, 3),
(15, 8),
(15, 1),
(15, 7),
(16, 5),
(16, 3),
(16, 7),
(17, 3),
(17, 2),
(18, 7),
(18, 6),
(18, 2),
(19, 2),
(19, 4),
(19, 7),
(20, 8),
(20, 4),
(20, 1),
(20, 2),
(21, 7),
(21, 8),
(21, 5),
(21, 1),
(21, 4),
(22, 1),
(22, 3),
(22, 7),
(22, 4),
(22, 5),
(23, 8),
(23, 2),
(23, 3),
(24, 8),
(24, 1),
(24, 4),
(24, 3),
(24, 6),
(25, 8),
(25, 2),
(25, 5),
(26, 7),
(26, 5),
(27, 2),
(27, 6),
(28, 3),
(28, 7),
(28, 4),
(28, 2),
(28, 1),
(29, 7),
(29, 3),
(29, 2),
(29, 4),
(30, 6),
(30, 7),
(30, 4),
(30, 3),
(31, 5),
(31, 7),
(31, 1),
(31, 4),
(31, 6),
(32, 6),
(32, 2),
(33, 1),
(33, 7),
(34, 4),
(34, 2),
(35, 3),
(35, 2),
(36, 8),
(36, 6),
(36, 1),
(37, 8),
(37, 6),
(37, 3),
(38, 3),
(38, 5),
(38, 7),
(38, 1),
(39, 5),
(39, 1),
(39, 8),
(40, 5),
(40, 8);

INSERT INTO estate_schools (estate_id, school_id, distance_km) VALUES
(1, 1, 2.47),
(1, 2, 4.81),
(2, 2, 1.57),
(2, 3, 3.72),
(3, 3, 0.54),
(3, 4, 3.61),
(4, 4, 2.31),
(4, 5, 0.96),
(5, 5, 2.77),
(5, 6, 4.33),
(6, 6, 2.22),
(6, 7, 1.04),
(7, 7, 3.45),
(7, 8, 4.02),
(8, 8, 1.41),
(8, 9, 2.43),
(9, 9, 1.49),
(9, 10, 2.78),
(10, 10, 1.39),
(10, 11, 4.32),
(11, 11, 2.93),
(11, 12, 0.97),
(12, 12, 3.37),
(12, 1, 3.36),
(13, 1, 2.95),
(13, 2, 3.68),
(14, 2, 1.69),
(14, 3, 3.8),
(15, 3, 3.39),
(15, 4, 1.72),
(16, 4, 2.89),
(16, 5, 2.92),
(17, 5, 1.85),
(17, 6, 2.46),
(18, 6, 2.64),
(18, 7, 1.71),
(19, 7, 3.03),
(19, 8, 4.24),
(20, 8, 0.58),
(20, 9, 4.47),
(21, 9, 1.08),
(21, 10, 2.59),
(22, 10, 2.25),
(22, 11, 2.21),
(23, 11, 0.39),
(23, 12, 4.33),
(24, 12, 0.88),
(24, 1, 1.45),
(25, 1, 2.85),
(25, 2, 2.03),
(26, 2, 3.12),
(26, 3, 3.66),
(27, 3, 1.18),
(27, 4, 0.55),
(28, 4, 3.33),
(28, 5, 0.89),
(29, 5, 2.6),
(29, 6, 2.7),
(30, 6, 2.73),
(30, 7, 3.61),
(31, 7, 2.37),
(31, 8, 2.71),
(32, 8, 2.84),
(32, 9, 0.92),
(33, 9, 1.01),
(33, 10, 3.61),
(34, 10, 1.28),
(34, 11, 3.12),
(35, 11, 1.81),
(35, 12, 2.89),
(36, 12, 1.66),
(36, 1, 3.86),
(37, 1, 1.36),
(37, 2, 3.66),
(38, 2, 1.17),
(38, 3, 1.63),
(39, 3, 0.69),
(39, 4, 1.37),
(40, 4, 0.68),
(40, 5, 2.91);

CREATE INDEX idx_estates_search ON estates (status, property_type, district);
CREATE INDEX idx_estates_price ON estates (price_vnd);
CREATE INDEX idx_estates_bedrooms ON estates (bedrooms);
CREATE INDEX idx_estates_area ON estates (area_m2);
CREATE INDEX idx_schools_district_level ON schools (district, level);
CREATE INDEX idx_estate_schools_school ON estate_schools (school_id, distance_km);

COMMIT;

-- Useful practice queries:
-- 1) Find 5 available apartments under 3 billion VND with at least 2 bedrooms:
-- SELECT * FROM estates
-- WHERE status = 'available' AND property_type = 'apartment'
--   AND price_vnd <= 3000000000 AND bedrooms >= 2
-- ORDER BY price_vnd ASC LIMIT 5;
--
-- 2) Find estates with a primary school within 2 km:
-- SELECT e.code, e.title, s.name, es.distance_km
-- FROM estates e
-- JOIN estate_schools es ON es.estate_id = e.id
-- JOIN schools s ON s.id = es.school_id
-- WHERE s.level = 'primary' AND es.distance_km <= 2
-- ORDER BY e.code, es.distance_km;
--
-- 3) Find estates with a swimming pool:
-- SELECT e.code, e.title
-- FROM estates e
-- JOIN estate_amenities ea ON ea.estate_id = e.id
-- JOIN amenities a ON a.id = ea.amenity_id
-- WHERE a.code = 'swimming_pool';
