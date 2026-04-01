# Sistem Pemesanan Kendaraan — PT NikelIndo Mining

Aplikasi web untuk monitoring dan pemesanan kendaraan pada perusahaan tambang nikel. Mendukung pemesanan kendaraan dengan persetujuan berjenjang (multi-level approval), dashboard monitoring, dan export laporan.

## Tech Stack

| Component             | Version   |
| --------------------- | --------- |
| **PHP**               | 8.3       |
| **Laravel Framework** | 13.x      |
| **MySQL**             | 9.6       |
| **Tailwind CSS**      | 4.x (CDN) |
| **Chart.js**          | 4.x (CDN) |

## Daftar Akun (Username & Password)

| Role           | Email                       | Password      |
| -------------- | --------------------------- | ------------- |
| **Admin**      | `admin@nikelindo.co.id`     | `password123` |
| **Approver 1** | `approver1@nikelindo.co.id` | `password123` |
| **Approver 2** | `approver2@nikelindo.co.id` | `password123` |
| **Approver 3** | `approver3@nikelindo.co.id` | `password123` |
| **Approver 4** | `approver4@nikelindo.co.id` | `password123` |

## Instalasi & Setup

### Prasyarat

- PHP >= 8.3 dengan extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`
- Composer
- MySQL >= 8.0
- Node.js (opsional, untuk build Vite assets)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repo-url>
cd technical-test

# 2. Install PHP dependencies
composer install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
#    DB_DATABASE=technical_test
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Buat database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS technical_test;"

# 6. Jalankan migration & seeder
php artisan migrate:fresh --seed

# 7. Jalankan server
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

## Panduan Penggunaan

### 1. Login

- Buka aplikasi, masukkan email dan password sesuai tabel akun di atas
- Admin akan diarahkan ke Dashboard
- Approver akan diarahkan ke Dashboard (menu Approval tersedia di sidebar)

### 2. Dashboard

- Menampilkan ringkasan: total kendaraan, pemesanan aktif, pending approval, dan biaya BBM bulan ini
- 4 grafik interaktif:
    - **Pemesanan per Bulan** (bar chart)
    - **Status Kendaraan** (doughnut chart)
    - **Konsumsi BBM** (line chart)
    - **Distribusi Status Pemesanan** (doughnut chart)

### 3. Pemesanan Kendaraan (Admin)

- Klik **"Buat Pemesanan Baru"** di halaman Pemesanan
- Pilih kendaraan yang tersedia dan driver
- Tentukan tanggal penggunaan dan keperluan
- Pilih minimal **2 approver** (bisa ditambah lebih dari 2 level)
- Submit pemesanan → Status: **Menunggu Persetujuan**

### 4. Persetujuan Berjenjang (Approver)

- Login sebagai approver
- Buka menu **"Daftar Approval"** di sidebar
- Klik **"Review"** pada pemesanan yang perlu ditindaklanjuti
- Approver Level 1 review terlebih dahulu
- Setelah Level 1 menyetujui, Approver Level 2 baru bisa review
- Jika semua level menyetujui → Status booking: **Disetujui**
- Jika salah satu level menolak → Status booking: **Ditolak**

### 5. Manajemen Kendaraan & Driver (Admin)

- Lihat dan filter daftar kendaraan/driver
- Tambah kendaraan/driver baru melalui modal form
- Mendukung kendaraan milik perusahaan dan sewa

### 6. Laporan & Export (Admin)

- Buka menu **"Laporan"**
- Pilih rentang tanggal
- Lihat ringkasan statistik pemesanan
- Klik **"Export Excel"** untuk mengunduh laporan dalam format Excel (.xlsx)

## Struktur Database (Physical Data Model)

![ERD](./README/ERD.png)

| Tabel                | Deskripsi                                          |
| -------------------- | -------------------------------------------------- |
| `users`              | Data pengguna (admin & approver)                   |
| `regions`            | Data lokasi (kantor pusat, cabang, 6 tambang)      |
| `vehicles`           | Data kendaraan (angkutan orang/barang, milik/sewa) |
| `drivers`            | Data driver                                        |
| `vehicle_bookings`   | Pemesanan kendaraan                                |
| `booking_approvals`  | Persetujuan berjenjang (dinamis, min. 2 level)     |
| `fuel_logs`          | Log konsumsi BBM                                   |
| `service_schedules`  | Jadwal service kendaraan                           |
| `vehicle_usage_logs` | Riwayat pemakaian kendaraan                        |
| `activity_logs`      | Log aktivitas aplikasi                             |

## Alur Proses (Activity Diagram)

![Activity Diagram](./README/Activity%20Diagram.png)

## Fitur Utama

- **2 Role User**: Admin (pengelola pool kendaraan) & Approver (pemberi persetujuan)
- **Pemesanan Kendaraan**: Admin input pemesanan, tentukan driver & approver
- **Persetujuan Berjenjang**: Minimum 2 level, dinamis (bisa ditambah)
- **Approval via Aplikasi**: Approver setuju/tolak dengan catatan
- **Dashboard Grafik**: 4 chart interaktif (Chart.js) untuk monitoring
- **Export Excel**: Laporan periodik pemesanan kendaraan
- **Activity Log**: Setiap proses tercatat di database & log file
- **Responsive UI**: Desain mobile-friendly dengan dark mode
- **Data Regional**: 8 region (1 kantor pusat, 1 cabang, 6 tambang)

## Activity Log

Setiap aksi penting dicatat di tabel `activity_logs` dan file log Laravel (`storage/logs/`):

- Login / Logout
- Pembuatan pemesanan
- Approval / Rejection
- Pembuatan kendaraan & driver
- Export laporan

## License

MIT
