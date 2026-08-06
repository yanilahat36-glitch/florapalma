# 🚀 Panduan Onlinekan Aplikasi "FloraPalma" ke HSP (Hosting Service Provider)

Panduan lengkap untuk mengonlinekan aplikasi Web **FloraPalma Manager (CodeIgniter 4)** melalui Hosting Service Provider (HSP) lokal murah seperti **Rumahweb Indonesia**, **Niagahoster**, atau **Hostinger** menggunakan domain `.my.id`.

---

## 💰 1. Rekomendasi Provider Hosting & Domain Termurah

* **Provider Hosting**: Rumahweb Indonesia / Niagahoster / Hostinger Indonesia.
* **Ekstensi Domain**: `.my.id` (Domain resmi identitas Indonesia, sangat murah & cepat diakses).
* **Estimasi Biaya**:
  * Domain `.my.id`: **~Rp 12.000 - Rp 15.000 / tahun**.
  * Shared Hosting Starter: **~Rp 15.000 - Rp 30.000 / bulan**.
  * **Total Biaya**: **Akurat di kisaran Rp 30.000 - Rp 50.000**.

---

## 📦 2. Langkah-Langkah Pembelian Domain & Hosting (Contoh: Rumahweb)

1. Kunjungi situs resmi Penyedia Hosting (misal: [rumahweb.com](https://www.rumahweb.com)).
2. Masukkan nama domain pilihan Anda di kolom pencarian (misal: `florapalma.my.id` atau `sawita-cantik.my.id`).
3. Pilih ekstensi **.my.id** dan klik tombol **Cari / Beli**.
4. Pilih paket hosting **Shared Hosting Starter / Micro**.
5. Selesaikan proses Checkout & lakukan pembayaran melalui QRIS / Transfer Bank / E-Wallet.
6. Tunggu email konfirmasi yang berisi **Akses cPanel / DirectAdmin** (URL cPanel, Username, dan Password).

---

## 🗄️ 3. Langkah Export & Import Database MySQL

### A. Export Database dari Lokal (XAMPP / phpMyAdmin)
1. Buka phpMyAdmin lokal Anda (`http://localhost/phpmyadmin`).
2. Pilih nama database proyek Anda.
3. Atau gunakan file **`database.sql`** yang telah kami persiapkan di root folder proyek ini.

### B. Import Database ke cPanel Hosting
1. Login ke **cPanel** hosting Anda (`https://namadomain.my.id/cpanel`).
2. Cari dan buka menu **MySQL® Database Wizard**.
3. Buat nama database baru, contoh: `userhost_florapalma`.
4. Buat username database baru dan kata sandi yang kuat.
5. Centang **ALL PRIVILEGES** lalu klik **Make Changes**.
6. Kembali ke Dashboard cPanel, buka menu **phpMyAdmin**.
7. Pilih database `userhost_florapalma` yang baru dibuat.
8. Klik tab **Import** -> Pilih file `database.sql` -> Klik **Go / Kirim**.

---

## 📁 4. Langkah Upload File Proyek ke Hosting

1. Di komputer lokal Anda, kompres seluruh isi folder proyek ini menjadi satu file `.zip` (misal: `florapalma_app.zip`).
2. Buka cPanel hosting Anda, lalu masuk ke menu **File Manager**.
3. Buka folder **`public_html`**.
4. Klik tombol **Upload** di bagian atas, pilih file `florapalma_app.zip`.
5. Setelah indikator upload mencapai 100% (berwarna hijau), kembali ke `public_html` dan klik **Extract** pada file `.zip`.

---

## ⚙️ 5. Konfigurasi CodeIgniter 4 di Hosting

### A. Pengaturan File `.env`
Buka file `.env` di File Manager cPanel, lalu sesuaikan konfigurasi berikut:

```ini
# ENVIRONMENT
CI_ENVIRONMENT = production

# APP BASE URL (Sesuaikan dengan domain Anda)
app.baseURL = 'https://namadomain.my.id/'

# DATABASE CONFIGURATION (Gunakan credential cPanel)
database.default.hostname = localhost
database.default.database = userhost_florapalma
database.default.username = userhost_dbuser
database.default.password = PasswordDatabaseAnda123!
database.default.DBDriver = MySQLi
database.default.port = 3306

# SESSION CONFIG
session.driver = CodeIgniter\Session\Handlers\FileHandler
session.savePath = writable/session
```

### B. Setting `.htaccess` di Folder Root (`public_html`)
Agar URL aplikasi langsung mengarah ke `public/index.php` tanpa perlu mengetikkan `/public` di URL browser, buat atau edit file **`.htaccess`** di dalam folder `public_html`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^$ public/ [L]
    RewriteRule (.*) public/$1 [L]
</IfModule>
```

---

## 🔒 6. Pengaturan Permission Folder `writable`

Folder `writable` di CodeIgniter 4 membutuhkan izin menulis (write permission) untuk menyimpan cache dan file session:

1. Di File Manager cPanel, klik kanan folder **`writable`**.
2. Pilih **Change Permissions**.
3. Ubah nilainya menjadi **`775`** atau **`777`** (centang kolom Write).
4. Pastikan folder `writable/session`, `writable/cache`, dan `writable/logs` juga sudah memiliki izin menulis.

---

## 🌸 7. Pengujian Aplikasi Online

1. Buka browser dan ketik alamat URL domain Anda: `https://namadomain.my.id`
2. Halaman akan otomatis mengarah ke Form Login Aesthetic FloraPalma.
3. Masuk menggunakan akun default:
   * **Email**: `admin@florapalma.com`
   * **Password**: `password123`
4. Uji coba seluruh fitur:
   * ✅ **Dashboard**: Cek stat total kebun, total luas lahan, produksi bulan ini, dan Grafik Chart.js.
   * ✅ **Data Kebun**: Cek Tambah, Edit, dan Hapus data kebun.
   * ✅ **Data Blok Kebun**: Cek Tambah, Edit, dan Hapus data blok kebun.
   * ✅ **Data Hasil Panen**: Cek Catat Panen Baru dan update tonase.

---
*Selamat! Aplikasi SIM Kebun Sawit FloraPalma Anda sekarang sudah resmi online dan siap dipresentasikan untuk Tugas Pemrograman Web TIF 2B.* ✨
