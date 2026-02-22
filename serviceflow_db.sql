CREATE DATABASE IF NOT EXISTS serviceflow_db;
USE serviceflow_db;

-- =====================
-- TABLE: user
-- =====================
CREATE TABLE user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL,
  role ENUM('admin','provider','customer') DEFAULT 'customer',
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO user VALUES
(1,'Administrator','admin','$2a$12$d5wk0iiYkKycxaO2sIp7k.ZAR2cntF1cCWjjRe.8WXvqrLmdqEhCy','admin@serviceflow.com','admin',1,'2026-01-28 14:22:33','2026-01-28 15:00:35'),
(2,'Teknisi Satu','teknisi1','$2a$12$/XRyF8SCUV9ZioaPFUVwgOTcdjEkVRrG6X/GBSlW/TAVKpLzDYPVC','teknisi1@serviceflow.com','provider',1,'2026-01-28 14:22:33','2026-01-28 15:56:36'),
(3,'Syuhada','syuhada','$2y$12$sQ3f3x7COJKXrODdC1ryMe6m1NGF35SZdoXeHCjl5IO6d5VSId/o6','hada@gmail.com','provider',1,'2026-01-28 16:10:57','2026-01-28 16:11:29');

-- =====================
-- TABLE: services
-- =====================
CREATE TABLE services (
  id_service INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO services VALUES
(1,'Ganti Layar LCD','Penggantian layar LCD untuk berbagai tipe HP',350000,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(2,'Ganti Baterai','Penggantian baterai original dengan garansi 3 bulan',200000,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(3,'Perbaikan Software','Flash ulang, install aplikasi, perbaikan sistem',150000,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(4,'Ganti Kamera','Penggantian kamera depan/belakang',250000,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(5,'Perbaikan Port Charger','Perbaikan atau penggantian port charging',180000,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(7,'Ganti baterai dan LCD','menggan baterai dan lcd',400001,'2026-01-28 23:32:21','2026-01-28 23:32:55');

-- =====================
-- TABLE: spare_parts
-- =====================
CREATE TABLE spare_parts (
  id_part INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  price DECIMAL(10,2) NOT NULL,
  stock INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO spare_parts VALUES
(1,'LCD iPhone 11','Layar LCD original iPhone 11',NULL,450000,15,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(2,'Baterai Samsung A52','Baterai original Samsung A52',NULL,180000,20,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(4,'Port Charger iPhone','Port charging original iPhone',NULL,150000,25,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(5,'Speaker OPPO A74','Speaker original OPPO A74',NULL,90000,30,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(6,'LCD Vivo Y35','brand new from china','sp_1769644572_697aa21c95c0c.jpeg',3000001,2,'2026-01-28 15:53:43','2026-01-28 23:56:12');

-- =====================
-- TABLE: orders
-- =====================
CREATE TABLE orders (
  id_order INT AUTO_INCREMENT PRIMARY KEY,
  id_client INT NOT NULL,
  id_provider INT,
  id_service INT NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  customer_phone VARCHAR(20),
  device_info TEXT,
  device_imei VARCHAR(50),
  notes TEXT,
  status ENUM('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  amount DECIMAL(10,2) NOT NULL,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  completed_date TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  FOREIGN KEY (id_client) REFERENCES user(id_user) ON DELETE CASCADE,
  FOREIGN KEY (id_provider) REFERENCES user(id_user) ON DELETE SET NULL,
  FOREIGN KEY (id_service) REFERENCES services(id_service) ON DELETE CASCADE
);

INSERT INTO orders VALUES
(1,1,2,1,'Budi Santoso','081234567890','iPhone 11 - Layar pecah',NULL,NULL,'completed',350000,'2026-01-28 14:22:33',NULL,'2026-01-28 14:22:33','2026-01-28 14:22:33'),
(2,1,2,2,'Siti Aminah','082345678901','Samsung A52 - Baterai boros',NULL,NULL,'completed',200000,'2026-01-28 14:22:33',NULL,'2026-01-28 14:22:33','2026-01-28 18:24:33'),
(3,1,NULL,3,'Agus Firmansyah','083456789012','Xiaomi Redmi Note 10 - Error sistem',NULL,NULL,'in_progress',150000,'2026-01-28 14:22:33',NULL,'2026-01-28 14:22:33','2026-01-28 18:00:54'),
(4,1,2,2,'Suhada','0928381902823','iPhone11','', 'Matot','completed',200000,'2026-01-28 15:55:14',NULL,'2026-01-28 15:55:14','2026-01-28 18:24:20'),
(5,1,3,4,'Budi','093839223','ipon','', 'apa aja bisa','completed',250000,'2026-01-28 16:18:09',NULL,'2026-01-28 16:18:09','2026-01-28 16:35:33'),
(6,1,3,5,'Budi','089283824','samsung','', 'rusak semua','completed',180000,'2026-01-28 17:04:20','2026-01-28 17:35:52','2026-01-28 17:04:20','2026-01-28 17:35:52');

-- =====================
-- TABLE: order_spare_parts
-- =====================
CREATE TABLE order_spare_parts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_order INT NOT NULL,
  id_part INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE,
  FOREIGN KEY (id_part) REFERENCES spare_parts(id_part) ON DELETE CASCADE
);
