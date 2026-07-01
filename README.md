# 🔧 Sistem Pakar Diagnosa Kerusakan Laptop

Sistem cerdas untuk mendiagnosa masalah pada laptop menggunakan:

- **NLP (Natural Language Processing)** dengan Google Gemini API + local fallback
- **Backward Chaining** untuk diagnosis berbasis rule
- **Chatbot Interface** untuk UX yang lebih baik

> 📚 **DOCUMENTATION:** Lihat file [QUICK_START.md](QUICK_START.md) untuk setup cepat, [ARCHITECTURE_AND_TESTING.md](ARCHITECTURE_AND_TESTING.md) untuk detail lengkap, dan [TESTING_GUIDE.md](TESTING_GUIDE.md) untuk testing procedures.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Quick Start](#quick-start)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Akun Default](#akun-default)
- [Struktur Proyek](#struktur-proyek)
- [Panduan Penggunaan](#panduan-penggunaan)
- [NLP & Gemini Integration](#nlp--gemini-integration)
- [Testing](#testing)

## ✨ Fitur Utama

### Untuk User:

- ✓ Dashboard interaktif
- ✓ Form diagnosa dengan 20 gejala
- ✓ Hasil diagnosa real-time
- ✓ Riwayat diagnosa
- ✓ Rekomendasi perbaikan

### Untuk Admin:

- ✓ Dashboard statistik
- ✓ CRUD Gejala (20 gejala predefined)
- ✓ CRUD Kerusakan (6 kategori)
- ✓ CRUD Rule (11 rule dengan operator AND/OR)
- ✓ Kelola User
- ✓ Lihat riwayat diagnosa semua user

### Sistem:

- ✓ Backward Chaining Engine
- ✓ Role-based access control (Admin/User)
- ✓ Authentication & Authorization
- ✓ Database relasional MySQL

## 🛠️ Teknologi

- **Backend:** Laravel 11
- **Frontend:** Blade Template + Bootstrap 5
- **Database:** MySQL
- **Authentication:** Laravel Auth
- **PHP:** ^8.2

## 📦 Instalasi

### Prasyarat:

1. PHP 8.2 atau lebih tinggi
2. Composer
3. MySQL Server
4. Git (opsional)

### Langkah-langkah:

#### 1. Clone atau Download Project

```bash
# Jika menggunakan git
git clone <repository-url> sistem-pakar
cd sistem-pakar

# Atau extract zip langsung ke folder sistem-pakar
```

#### 2. Install Dependencies

```bash
composer install
```

#### 3. Setup Environment File

File `.env` sudah disediakan dengan konfigurasi default. Sesuaikan jika perlu:

```env
APP_NAME="Sistem Pakar Diagnosa Laptop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_pakar
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Generate Application Key

```bash
php artisan key:generate
```

## 🗄️ Konfigurasi Database

### Membuat Database MySQL:

#### Opsi 1: Menggunakan MySQL Command Line

```bash
mysql -u root -p
```

Kemudian jalankan:

```sql
CREATE DATABASE sistem_pakar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### Opsi 2: Menggunakan phpMyAdmin

1. Buka phpMyAdmin http://localhost/phpmyadmin
2. Klik "New" atau "Database"
3. Nama: `sistem_pakar`
4. Collation: `utf8mb4_unicode_ci`
5. Klik Create

#### Opsi 3: Update .env jika nama database berbeda

Jika Anda menggunakan nama database lain, edit `.env`:

```env
DB_DATABASE=nama_database_anda
DB_USERNAME=username_anda
DB_PASSWORD=password_anda
```

## 🚀 Menjalankan Aplikasi

### Step 1: Run Migrations

```bash
php artisan migrate
```

### Step 2: Seed Database (dengan data default)

```bash
php artisan db:seed
```

Data yang akan di-seed:

- 1 Admin user
- 1 Regular user
- 20 Gejala
- 6 Kategori Kerusakan
- 11 Rule dengan Gejala

### Step 3: Jalankan Development Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### Atau Menggunakan Built-in Server PHP:

```bash
php -S localhost:8000 -t public
```

## 👤 Akun Default

### Admin Account:

- **Email:** admin@gmail.com
- **Password:** password
- **Role:** Admin (akses penuh ke admin panel)

### User Account:

- **Email:** user@gmail.com
- **Password:** password
- **Role:** User (akses ke diagnosa dan riwayat)

## 📁 Struktur Proyek

```
sistem-pakar/
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── AdminController.php
│   │   │   └── UserController.php
│   │   ├── Middleware/
│   │   │   ├── CheckAdmin.php
│   │   │   └── CheckUser.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Gejala.php
│   │   ├── Kerusakan.php
│   │   ├── Rule.php
│   │   ├── Diagnosa.php
│   │   └── DiagnosaDetail.php
│   ├── Services/
│   │   └── BackwardChainingService.php
│   └── Providers/
├── bootstrap/
├── config/
│   ├── app.php
│   ├── database.php
│   └── ...
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_gejalas_table.php
│   │   ├── 2024_01_01_000003_create_kerusakans_table.php
│   │   ├── 2024_01_01_000004_create_rules_table.php
│   │   ├── 2024_01_01_000005_create_rule_gejala_table.php
│   │   ├── 2024_01_01_000006_create_diagnosas_table.php
│   │   └── 2024_01_01_000007_create_diagnosa_details_table.php
│   └── seeders/
│       ├── UserSeeder.php
│       ├── GejalaSeeder.php
│       ├── KerusakanSeeder.php
│       ├── RuleSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   ├── css/
│   ├── js/
│   └── index.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── gejala/
│   │   │   ├── kerusakan/
│   │   │   ├── rule/
│   │   │   ├── user/
│   │   │   └── diagnosa/
│   │   └── user/
│   │       ├── dashboard.blade.php
│   │       ├── diagnosa.blade.php
│   │       ├── hasil.blade.php
│   │       └── riwayat.blade.php
│   └── css/
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── storage/
├── tests/
├── .env
├── .env.example
├── composer.json
├── composer.lock
├── artisan
└── README.md
```

## 🎯 Panduan Penggunaan

### Sebagai Admin:

1. **Login** ke http://localhost:8000/login
    - Email: admin@gmail.com
    - Password: password

2. **Dashboard Admin**
    - Lihat statistik user, diagnosa, gejala, dan kerusakan
    - Akses menu kelola basis pengetahuan

3. **Kelola Gejala**
    - Tambah gejala baru dengan kode unik
    - Edit deskripsi dan pertanyaan gejala
    - Hapus gejala yang tidak diperlukan
    - Lihat semua gejala dalam bentuk tabel

4. **Kelola Kerusakan**
    - Tambah kategori kerusakan baru
    - Edit nama dan rekomendasi perbaikan
    - Hapus kategori kerusakan
    - Lihat semua kerusakan dalam bentuk tabel

5. **Kelola Rule**
    - Buat rule baru dengan operator AND/OR
    - Hubungkan rule dengan gejala-gejala
    - Edit dan hapus rule yang sudah ada
    - Lihat rule dengan gejala yang termasuk

6. **Kelola User**
    - Lihat daftar semua user yang terdaftar
    - Hapus user jika diperlukan

7. **Riwayat Diagnosa**
    - Lihat riwayat diagnosa semua user
    - Lihat detail diagnosa termasuk gejala yang dipilih

### Sebagai User:

1. **Register** atau login
    - Buat akun baru atau gunakan akun demo
    - Email: user@gmail.com, Password: password

2. **Dashboard User**
    - Lihat statistik diagnosa Anda
    - Lihat hasil diagnosa terakhir

3. **Mulai Diagnosa**
    - Klik "Mulai Sekarang" atau "Mulai Diagnosa"
    - Jawab pertanyaan-pertanyaan gejala yang ditampilkan
    - Pilih gejala yang Anda alami dengan checkbox
    - Klik "Proses Diagnosa"

4. **Lihat Hasil**
    - Sistem akan menampilkan hasil diagnosa
    - Jika ditemukan kerusakan, lihat rekomendasi perbaikan
    - Jika tidak ditemukan, konsultasi dengan teknisi

5. **Riwayat Diagnosa**
    - Lihat semua diagnosa yang pernah dilakukan
    - Klik "Lihat Detail" untuk melihhat detail diagnosa lama

## 🔄 Algoritma Backward Chaining

Sistem menggunakan metode Backward Chaining untuk diagnosa:

```
1. Sistem dimulai dari hipotesis (kerusakan)
2. Cari rule yang cocok dengan kerusakan
3. Cek apakah kondisi gejala dari user cocok
4. Jika operator AND: semua gejala harus terpenuhi
5. Jika operator OR: minimal satu gejala harus terpenuhi
6. Jika rule cocok: return kerusakan
7. Jika tidak ada yang cocok: return "tidak dapat dipastikan"
```

## 🐛 Troubleshooting

### Database connection error

```
Error: could not find driver
```

**Solusi:** Pastikan MySQL extension sudah aktif di php.ini

- Cari line: `;extension=pdo_mysql`
- Hapus titik koma di depannya: `extension=pdo_mysql`
- Restart Apache/Nginx

### Migration error

```
Error: Base table or view already exists
```

**Solusi:** Hapus table terlebih dahulu atau gunakan:

```bash
php artisan migrate:reset
php artisan migrate
```

### Port 8000 already in use

```bash
# Gunakan port berbeda
php artisan serve --port=8001
```

### Composer not found

```bash
# Install Composer dari https://getcomposer.org
# Atau download file dengan curl:
curl -sS https://getcomposer.org/installer | php

# Pindahkan ke PATH:
mv composer.phar /usr/local/bin/composer
```

## 📝 Basis Pengetahuan

### 20 Gejala (G01-G20):

1. G01 - Layar gelap
2. G02 - Backlight mati
3. G03 - Garis pada layar
4. G04 - Gambar samar
5. G05 - Layar berkedip
6. G06 - Tidak mengisi daya
7. G07 - Baterai cepat habis
8. G08 - Mati tiba-tiba
9. G09 - Blue Screen (BSOD)
10. G10 - Restart sendiri
11. G11 - Tidak bisa booting
12. G12 - Bunyi beep
13. G13 - Laptop lambat
14. G14 - Freeze/hang
15. G15 - OS gagal load
16. G16 - Bunyi klik HDD
17. G17 - Tombol tidak respon
18. G18 - Ghosting key
19. G19 - Tidak menyala
20. G20 - Tidak ada respon

### 6 Kategori Kerusakan (K01-K06):

- K01 - Kerusakan Layar
- K02 - Kerusakan Baterai
- K03 - Kerusakan RAM
- K04 - Kerusakan Storage
- K05 - Kerusakan Keyboard
- K06 - Kerusakan Motherboard

### 11 Rule Decision:

Lihat tabel di database atau di admin panel untuk detail lengkap setiap rule.

## 🧠 NLP Integration & Gemini API

Sistem ini dilengkapi dengan **Natural Language Processing** untuk ekstraksi gejala otomatis dari input user:

### Features:

- **Gemini API Integration**: Ekstraksi gejala dari natural language input
- **Local Fallback**: Keyword matching dengan ~300+ mapping phrases
- **Automatic Source Tracking**: Log menunjukkan apakah input diproses Gemini atau local fallback
- **Robust Error Handling**: Sistem tetap berfungsi tanpa API key

### Configuration:

```bash
# Optional: Add Gemini API Key di .env
GEMINI_API_KEY=your-google-gemini-api-key

# Tanpa API key: Sistem tetap berfungsi dengan local fallback ✅
```

### How It Works:

```
User Input (natural language)
    ↓
Check GEMINI_API_KEY
    ├─ YES → Gemini API (source: 'gemini')
    │   ├─ Success → Extract gejala JSON
    │   ├─ Rate Limited → Fallback to local
    │   └─ Error → Fallback to local
    └─ NO → Local fallback (source: 'local')
        └─ Keyword matching (~300+ phrases)
    ↓
Gejala Mapping (GejalaNlpService)
    ↓
Diagnosis (BackwardChainingService)
    ↓
Result + Source Indicator
```

### Test Gemini Connection:

```bash
# Check if Gemini API is accessible
curl http://localhost:8000/test-gemini

# Expected: "Gemini Connection OK" atau error message
```

### Chatbot Interface:

```
User dapat input keluhan dalam bahasa natural
Contoh:
- "Laptop panas banget, kipas berisik"
- "Layar saya gelap"
- "Laptop rusak" (akan trigger clarification)

Sistem otomatis extract gejala dan provide diagnosis
```

## 🧪 Testing

### Quick Test (1 menit)

```bash
# Jalankan automated test suite
run-tests.bat        # Windows
bash run-tests.sh    # Linux/Mac

# Expected: Test results dengan scores
```

### Manual Testing

```bash
# 1. Start server
php artisan serve

# 2. Open browser
http://localhost:8000

# 3. Test Gemini endpoint
http://localhost:8000/test-gemini

# 4. Login & test chatbot
User → Chatbot → Input keluhan → See diagnosis
```

### Detailed Testing Guide

Untuk panduan testing lengkap, lihat:

- [TESTING_GUIDE.md](TESTING_GUIDE.md) — Comprehensive test procedures
- [ARCHITECTURE_AND_TESTING.md](ARCHITECTURE_AND_TESTING.md) — System architecture & design

## 📚 Documentation

Referensi lengkap untuk setup, architecture, dan testing:

| Document                                                   | Purpose                                             |
| ---------------------------------------------------------- | --------------------------------------------------- |
| [QUICK_START.md](QUICK_START.md)                           | Setup cepat dalam < 10 menit                        |
| [ARCHITECTURE_AND_TESTING.md](ARCHITECTURE_AND_TESTING.md) | Architecture detail, NLP pipeline, diagnosis engine |
| [TESTING_GUIDE.md](TESTING_GUIDE.md)                       | Testing procedures, test cases, acceptance criteria |

## 📞 Support

Untuk pertanyaan atau laporan bug, silakan hubungi:

- Email support atau create an issue di repository
- Check logs: `storage/logs/laravel.log`
- Debug dengan: `php artisan tinker`

## 📄 Lisensi

Project ini dibuat untuk tujuan pendidikan. Bebas digunakan dan dimodifikasi.

---

**Made with ❤️ for Sistem Pakar Studies**
