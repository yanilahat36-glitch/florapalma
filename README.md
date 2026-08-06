# 🌸 FloraPalma Manager - SIM Kebun Sawit Aesthetic

Sistem Informasi Manajemen Kebun Sawit berbasis **CodeIgniter 4** dengan antarmuka **Aesthetic Feminine Professional Theme ("Ala-ala Cewe")**, dirancang khusus untuk memenuhi seluruh kriteria **Tugas Pemrograman Web TIF 2B**.

---

## 📌 Fitur Utama (Tugas 1)

1. **Form Login & Register Aesthetic**
   - Desain kartu glassmorphic pastel chic.
   - Fitur toggle password (*eye icon*), validasi input, proteksi session, dan alert notifikasi.
   - **Kredensial Default Login**:
     * **Email**: `admin@florapalma.com`
     * **Password**: `password123`

2. **Dashboard Interactive & Analytics**
   - **Stat Cards Agregat**:
     * **Total Kebun**: Menghitung jumlah lokasi kebun aktif.
     * **Total Luas Lahan**: Total luas hektar (Ha) lahan perkebunan.
     * **Total Produksi Bulan Ini**: Agregat tonase panen (Kg) bulan berjalan.
   - **Grafik Hasil Panen**: Grafik garis interaktif menggunakan **Chart.js** yang menampilkan tren volume panen (Kg) per tanggal panen.

3. **Modul Data Kebun (CRUD)**
   - Kolom: *Nama Kebun, Lokasi, Luas Lahan (Ha), Tahun Tanam, Keterangan, Status*.
   - Fitur Live Client-Side Search Filter & Manajemen Data.

4. **Modul Data Blok Kebun (CRUD)**
   - Kolom: *Kode Blok, Nama Blok, Luas Blok (Ha), Jumlah Pohon, Status Blok (Aktif, Peremajaan, Perawatan)*.
   - Terintegrasi dengan data kebun induk.

5. **Modul Data Hasil Panen (CRUD)**
   - Kolom: *Pilih Kebun, Pilih Blok Kebun (Dynamic Filtering), Jumlah Panen (Kg), Tanggal Panen, Janjang (TBS), Catatan*.
   - Filter otomatis dropdown pilihan blok berdasarkan kebun yang dipilih.

---

## 🎨 Desain & UI Aesthetic ("Ala-ala Cewe")

- **Skema Warna**: Soft Rose Pink (`#EC4899`), Blush Pink (`#FDF2F8`), Mint Emerald (`#10B981`), dan Warm Gold (`#F59E0B`).
- **Tipografi**: Google Fonts (`Plus Jakarta Sans` & `Outfit`).
- **Elemen Design**: Glassmorphic Cards (`backdrop-filter: blur`), Soft Badges, Animated Micro-interactions, dan Sidebar Collapsible Mobile Drawer.
- **Responsif**: 100% Fully Responsive di layar Smartphone, Tablet, dan Desktop.

---

## 🛠️ Teknologi & Stack

* **Framework**: CodeIgniter 4 (PHP 8.2+)
* **Database**: Dual Support (SQLite3 Zero-Dependency & MySQL / MariaDB)
* **Frontend**: HTML5, Vanilla CSS3 (`public/css/florapalma.css`), Bootstrap 5.3, FontAwesome 6
* **Data Visualization**: Chart.js

---

## 🚀 Panduan Memulai (Menjalankan di Lokal)

1. **Persyaratan Sistem**:
   - PHP 8.1 atau versi lebih baru (Extension `sqlite3`, `pdo_sqlite`, `intl`, `mbstring` diaktifkan).

2. **Jalankan Development Server**:
   Buka terminal di root folder proyek, lalu jalankan:
   ```bash
   php spark serve
   ```

3. **Akses di Browser**:
   Buka URL: **[http://localhost:8080](http://localhost:8080)**

4. **Masuk ke Sistem**:
   - **Email**: `admin@florapalma.com`
   - **Password**: `password123`

---

## 🗄️ Konfigurasi Database

Secara default, aplikasi menggunakan database **SQLite3** yang tersimpan di `writable/database.sqlite` sehingga dapat langsung dijalankan tanpa perlu menyalakan MySQL XAMPP.

Jika ingin beralih ke **MySQL (XAMPP / cPanel)**:
1. Import file [`database.sql`](database.sql) melalui phpMyAdmin.
2. Edit file `.env` dan sesuaikan pengaturan database:
   ```ini
   database.default.hostname = localhost
   database.default.database = nama_database_anda
   database.default.username = root
   database.default.password = 
   database.default.DBDriver = MySQLi
   ```

---

## 🌐 Panduan Deployment HSP / Hosting (Tugas 2)

Petunjuk lengkap mengonlinekan aplikasi melalui Hosting Service Provider (HSP) murah seperti Rumahweb dengan domain `.my.id` (kisaran ~Rp 10.000 - Rp 50.000) dapat dilihat pada dokumen:
👉 **[`PANDUAN_HOSTING_HSP.md`](PANDUAN_HOSTING_HSP.md)**

---

## 📁 Struktur Direktori Utama

```text
CI YANI/
├── app/
│   ├── Config/
│   │   ├── Database.php      # Setup Auto-Resolution SQLite3 & MySQL
│   │   ├── Filters.php       # Middleware Auth Protection
│   │   └── Routes.php        # Routing Aplikasi FloraPalma
│   ├── Controllers/
│   │   ├── Auth.php          # Controller Login, Register & Logout
│   │   ├── Dashboard.php     # Controller Agregat Stat & Chart
│   │   ├── Kebun.php         # Controller CRUD Data Kebun
│   │   ├── Blok.php          # Controller CRUD Data Blok
│   │   └── Panen.php         # Controller CRUD Data Hasil Panen
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── FarmModel.php
│   │   ├── ZoneModel.php
│   │   └── HarvestingRecordModel.php
│   └── Views/
│       ├── auth/             # Login & Register Views
│       ├── dashboard/        # Dashboard & Chart.js View
│       ├── kebun/            # CRUD Data Kebun Views
│       ├── blok/             # CRUD Data Blok Views
│       ├── panen/            # CRUD Data Hasil Panen Views
│       └── layouts/          # Template Main, Sidebar, Header, Footer
├── public/
│   └── css/
│       └── florapalma.css    # Custom Aesthetic Theme Stylesheet
├── writable/
│   └── database.sqlite       # Database SQLite3 Lokal
├── database.sql              # File SQL Dump untuk Import MySQL/phpMyAdmin
├── PANDUAN_HOSTING_HSP.md    # Dokumen Panduan Hosting (Tugas 2)
└── README.md                 # Dokumentasi Resmi Proyek
```

---
*Dikembangkan untuk Tugas Pemrograman Web TIF 2B.* ✨
