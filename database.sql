-- ============================================
-- AĞA Otomotiv - Veritabanı Şeması
-- E-Ticaret Oto Yedek Parça Sitesi
-- ============================================

CREATE DATABASE IF NOT EXISTS aga_otomotiv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aga_otomotiv;

-- ============================================
-- Ürünler Tablosu
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    brand ENUM('BMW', 'Mercedes', 'Audi') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'default.jpg',
    category VARCHAR(100) NOT NULL,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Siparişler Tablosu
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    card_number VARCHAR(20) DEFAULT NULL,
    card_expiry VARCHAR(10) DEFAULT NULL,
    card_cvv VARCHAR(5) DEFAULT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('beklemede', 'onaylandi', 'kargoda', 'teslim_edildi', 'iptal') DEFAULT 'beklemede',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Sipariş Ürünleri Tablosu
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Admin Kullanıcıları Tablosu
-- ============================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Varsayılan Admin Kullanıcısı
-- Kullanıcı: admin / Şifre: admin123
-- ============================================
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$YourHashedPasswordHere');

-- Gerçek hash oluşturulamadığı için PHP tarafında ilk çalıştırmada güncellenir
-- Şifre: admin123

-- ============================================
-- Örnek Ürünler - BMW
-- ============================================
INSERT INTO products (name, brand, price, description, image, category, featured) VALUES
('BMW Ön Fren Balatası', 'BMW', 1250.00, 'BMW 3 Serisi (F30/F31) için yüksek performanslı ön fren balata seti. Seramik karışımlı, uzun ömürlü ve sessiz fren deneyimi sunar.', 'bmw_fren_balata.jpg', 'Fren Sistemi', 1),
('BMW Yağ Filtresi', 'BMW', 1100.00, 'BMW N20/N26 motor serisi için orijinal kalitesinde yağ filtresi. Motorunuzun ömrünü uzatır.', 'bmw_yag_filtre.jpg', 'Motor Parçaları', 0),
('BMW Ön Amortisör', 'BMW', 3500.00, 'BMW 5 Serisi (G30) için ön amortisör takımı. Konforlu ve güvenli sürüş için tasarlanmıştır.', 'bmw_amortisor.jpg', 'Süspansiyon', 1),
('BMW Hava Filtresi', 'BMW', 1050.00, 'BMW 320i/328i için hava filtresi. Motorunuza temiz hava sağlayarak performansı artırır.', 'bmw_hava_filtre.jpg', 'Motor Parçaları', 0),
('BMW Far Seti (LED)', 'BMW', 8500.00, 'BMW 3 Serisi için tam LED far seti. Gece sürüşlerinde mükemmel aydınlatma sağlar.', 'bmw_far_led.jpg', 'Aydınlatma', 1),
('BMW Silecek Takımı', 'BMW', 1200.00, 'BMW X3 (G01) için ön silecek takımı. Aeroblade teknolojisi ile sessiz ve etkili silme.', 'bmw_silecek.jpg', 'Dış Aksesuar', 0),
('BMW Turbo Hortumu', 'BMW', 2200.00, 'BMW 520d için turbo basınç hortumu. Silikon takviyeli, yüksek sıcaklığa dayanıklı.', 'bmw_turbo_hortum.jpg', 'Motor Parçaları', 0),
('BMW Arka Fren Diski', 'BMW', 2800.00, 'BMW 4 Serisi için arka fren disk takımı (2 adet). Delikli ve kanallı performans diski.', 'bmw_fren_disk.jpg', 'Fren Sistemi', 1),
('BMW Radyatör', 'BMW', 4500.00, 'BMW E90 serisi için alüminyum radyatör. Üstün soğutma performansı sunar.', 'bmw_radyator.jpg', 'Soğutma Sistemi', 0),
('BMW Direksiyon Kutusu', 'BMW', 7500.00, 'BMW 5 Serisi için hidrolik direksiyon kutusu. OEM kalitesinde yeniden üretilmiştir.', 'bmw_direksiyon.jpg', 'Direksiyon', 0);

-- ============================================
-- Örnek Ürünler - Mercedes
-- ============================================
INSERT INTO products (name, brand, price, description, image, category, featured) VALUES
('Mercedes Ön Fren Balatası', 'Mercedes', 1400.00, 'Mercedes C Serisi (W205) için ön fren balata seti. Düşük toz üretimi ve yüksek frenleme gücü.', 'mercedes_fren_balata.jpg', 'Fren Sistemi', 1),
('Mercedes Yağ Filtresi', 'Mercedes', 1150.00, 'Mercedes OM651 dizel motor için yağ filtresi. Orijinal kalitesinde filtrasyon.', 'mercedes_yag_filtre.jpg', 'Motor Parçaları', 0),
('Mercedes Arka Amortisör', 'Mercedes', 3800.00, 'Mercedes E Serisi (W213) için arka amortisör seti. Airmatic süspansiyon uyumlu.', 'mercedes_amortisor.jpg', 'Süspansiyon', 1),
('Mercedes Klima Kompresörü', 'Mercedes', 6500.00, 'Mercedes C/E Serisi için klima kompresörü. R134a gazı uyumlu, yüksek verimli soğutma.', 'mercedes_klima.jpg', 'Klima Sistemi', 0),
('Mercedes Far Seti (Xenon)', 'Mercedes', 9200.00, 'Mercedes E Serisi için Xenon far seti. ILS (Akıllı Aydınlatma Sistemi) destekli.', 'mercedes_far_xenon.jpg', 'Aydınlatma', 1),
('Mercedes Triger Seti', 'Mercedes', 2100.00, 'Mercedes C200 için komple triger seti (kayış + gergi + avare). Zamanlama hassasiyeti için.', 'mercedes_triger.jpg', 'Motor Parçaları', 0),
('Mercedes Egzoz Manifoldu', 'Mercedes', 5200.00, 'Mercedes ML350 için egzoz manifoldu. Paslanmaz çelik, yüksek sıcaklık dayanımı.', 'mercedes_egzoz.jpg', 'Egzoz Sistemi', 0),
('Mercedes Ön Fren Diski', 'Mercedes', 3200.00, 'Mercedes S Serisi (W222) için ventilasyonlu ön fren diski. %40 daha iyi ısı dağılımı.', 'mercedes_fren_disk.jpg', 'Fren Sistemi', 0),
('Mercedes Cam Motoru', 'Mercedes', 1800.00, 'Mercedes C Serisi için elektrikli cam motoru (sol ön). Sessiz çalışma, uzun ömür.', 'mercedes_cam_motor.jpg', 'Elektrik', 0),
('Mercedes Debriyaj Seti', 'Mercedes', 4800.00, 'Mercedes Vito için komple debriyaj seti (baskı + balata + bilya). Ağır hizmet tipi.', 'mercedes_debriyaj.jpg', 'Şanzıman', 1);

-- ============================================
-- Örnek Ürünler - Audi
-- ============================================
INSERT INTO products (name, brand, price, description, image, category, featured) VALUES
('Audi Ön Fren Balatası', 'Audi', 1350.00, 'Audi A4 (B9) için ön fren balata seti. Yüksek sürtünme katsayısı, düşük aşınma.', 'audi_fren_balata.jpg', 'Fren Sistemi', 1),
('Audi Yağ Filtresi', 'Audi', 1080.00, 'Audi A3/A4 TFSI motor için yağ filtresi. Mikro partikül filtreleme teknolojisi.', 'audi_yag_filtre.jpg', 'Motor Parçaları', 0),
('Audi Ön Amortisör', 'Audi', 3600.00, 'Audi A6 (C7) için ön amortisör. Quattro S-line uyumlu, sportif sürüş hissi.', 'audi_amortisor.jpg', 'Süspansiyon', 1),
('Audi Turbo (Turboşarjer)', 'Audi', 9800.00, 'Audi A4 2.0 TDI için turboşarjer. Yeni nesil VTG teknolojisi, artırılmış güç çıkışı.', 'audi_turbo.jpg', 'Motor Parçaları', 1),
('Audi Far Seti (Matrix LED)', 'Audi', 9500.00, 'Audi A6 için Matrix LED far seti. Dinamik dönüş sinyali ve adaptif aydınlatma.', 'audi_far_matrix.jpg', 'Aydınlatma', 1),
('Audi Hava Süspansiyonu', 'Audi', 7200.00, 'Audi Q7 için arka hava süspansiyon körüğü. Orijinal kalite, araç seviyesini korur.', 'audi_hava_suspa.jpg', 'Süspansiyon', 0),
('Audi Katalitik Konvertör', 'Audi', 5800.00, 'Audi A3 1.8 TFSI için katalitik konvertör. Euro 6 emisyon standardına uygun.', 'audi_katalitik.jpg', 'Egzoz Sistemi', 0),
('Audi Arka Fren Diski', 'Audi', 2600.00, 'Audi A5 Sportback için arka fren disk seti. Yüksek karbon alaşımlı, çatlamaya dayanıklı.', 'audi_fren_disk.jpg', 'Fren Sistemi', 0),
('Audi Multitronic Yağı', 'Audi', 1500.00, 'Audi CVT şanzıman için Multitronic yağı (6 litre). Şanzıman ömrünü uzatır.', 'audi_multitronic.jpg', 'Şanzıman', 0),
('Audi Devirdaim Pompası', 'Audi', 2900.00, 'Audi A4/A6 için su pompası (devirdaim). Metal kanatlı, yüksek debirli soğutma.', 'audi_devirdaim.jpg', 'Soğutma Sistemi', 0);

-- ============================================
-- İletişim Mesajları Tablosu
-- ============================================
CREATE TABLE IF NOT EXISTS site_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('okunmadi', 'okundu', 'yanitlandi') DEFAULT 'okunmadi',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
