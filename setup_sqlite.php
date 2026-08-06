<?php

$dir = __DIR__ . '/writable';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$dbFile = $dir . '/database.sqlite';

if (file_exists($dbFile)) {
    @unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1. Users Table
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  phone TEXT,
  organization TEXT DEFAULT 'FloraPalma Plantation',
  role TEXT DEFAULT 'admin',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
");

// Insert User (Password: password123)
$passHash = password_hash('password123', PASSWORD_BCRYPT);
$stmt = $pdo->prepare("INSERT INTO users (id, name, email, password, phone, organization, role) VALUES (1, 'Flora Manager', 'admin@florapalma.com', ?, '081234567890', 'FloraPalma Executive', 'admin')");
$stmt->execute([$passHash]);

// 2. Farms Table
$pdo->exec("
CREATE TABLE IF NOT EXISTS farms (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  location TEXT NOT NULL,
  area_hectares REAL NOT NULL DEFAULT 0.00,
  established_date DATE,
  notes TEXT,
  status TEXT DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
");

$pdo->exec("
INSERT INTO farms (id, name, location, area_hectares, established_date, notes, status) VALUES
(1, 'Kebun Roselle Utama', 'Kampar, Riau', 450.50, '2018-03-15', 'Lahan utama varietas unggul Tenera dengan produktivitas tinggi.', 'active'),
(2, 'Kebun Bloom Garden', 'Muaro Jambi, Jambi', 320.00, '2019-07-20', 'Perkebunan sawit organik dengan irigasi modern.', 'active'),
(3, 'Kebun Jasmine Hills', 'Labuhanbatu, Sumatera Utara', 280.75, '2020-11-10', 'Lokasi berbukit landai, produktivitas stabil.', 'active');
");

// 3. Zones Table
$pdo->exec("
CREATE TABLE IF NOT EXISTS zones (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  farm_id INTEGER NOT NULL,
  zone_code TEXT NOT NULL,
  name TEXT NOT NULL,
  area_hectares REAL NOT NULL DEFAULT 0.00,
  tree_count INTEGER NOT NULL DEFAULT 0,
  status TEXT DEFAULT 'active',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (farm_id) REFERENCES farms(id) ON DELETE CASCADE
);
");

$pdo->exec("
INSERT INTO zones (id, farm_id, zone_code, name, area_hectares, tree_count, status) VALUES
(1, 1, 'BLK-A1', 'Blok Mawar Barat', 120.00, 16200, 'active'),
(2, 1, 'BLK-A2', 'Blok Melati Timur', 150.50, 20300, 'active'),
(3, 1, 'BLK-A3', 'Blok Dahlia Selatan', 180.00, 24300, 'active'),
(4, 2, 'BLK-B1', 'Blok Lotus Utara', 160.00, 21600, 'active'),
(5, 2, 'BLK-B2', 'Blok Orchid Tengah', 160.00, 21600, 'active'),
(6, 3, 'BLK-C1', 'Blok Tulip Permai', 140.00, 18900, 'maintenance');
");

// 4. Harvesting Records Table
$pdo->exec("
CREATE TABLE IF NOT EXISTS harvesting_records (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  farm_id INTEGER NOT NULL,
  zone_id INTEGER NOT NULL,
  harvest_date DATE NOT NULL,
  weight_harvested_kg REAL NOT NULL DEFAULT 0.00,
  bunches_harvested INTEGER DEFAULT 0,
  notes TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (farm_id) REFERENCES farms(id) ON DELETE CASCADE,
  FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE CASCADE
);
");

$today = date('Y-m-d');
$d1 = date('Y-m-d', strtotime('-12 days'));
$d2 = date('Y-m-d', strtotime('-10 days'));
$d3 = date('Y-m-d', strtotime('-8 days'));
$d4 = date('Y-m-d', strtotime('-5 days'));
$d5 = date('Y-m-d', strtotime('-3 days'));
$d6 = date('Y-m-d', strtotime('-1 days'));

$pdo->exec("
INSERT INTO harvesting_records (id, farm_id, zone_id, harvest_date, weight_harvested_kg, bunches_harvested, notes) VALUES
(1, 1, 1, '{$d1}', 14500.00, 725, 'Kualitas buah grade A, rendemen baik'),
(2, 1, 2, '{$d2}', 18200.50, 910, 'Panen maksimal cuaca cerah'),
(3, 1, 3, '{$d3}', 21000.00, 1050, 'Panen raya rotasi ke-3'),
(4, 2, 4, '{$d4}', 16800.00, 840, 'Kualitas TBS sangat segar'),
(5, 2, 5, '{$d5}', 17500.25, 875, 'Pengangkutan lancar ke PKS'),
(6, 3, 6, '{$d6}', 12400.00, 620, 'Kondisi jalur blok sedikit licin'),
(7, 1, 1, '{$today}', 15300.00, 765, 'Hasil panen terkini hari ini');
");

echo "SUCCESS: SQLite Database created at " . realpath($dbFile) . "\n";
