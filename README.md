# Aplikasi Penyortiran Laporan LKPM
### CodeIgniter 4.6.4 - Powerful & Gratis

## 📋 Daftar Isi
1. [Gambaran Umum](#gambaran-umum)
2. [Struktur Database](#struktur-database)
3. [Instalasi & Setup](#instalasi-setup)
4. [Struktur Aplikasi](#struktur-aplikasi)
5. [Fitur Utama](#fitur-utama)
6. [Deployment](#deployment)
7. [Mode AI/ML (Opsional)](#mode-ai-ml)

---

## 🎯 Gambaran Umum

**Aplikasi ini dirancang untuk:**
- Menyortir perusahaan berdasarkan status laporan LKPM
- Upload Excel untuk data perusahaan dan laporan LKPM
- Deteksi duplikat otomatis
- Notifikasi otomatis tanggal 1-5 setiap triwulan
- Laporan agregat akhir tahun
- Visualisasi dengan kode warna (Hijau/Kuning/Merah)

**Status Perusahaan:**
- 🟢 **HIJAU**: Lapor LKPM (aktif melaporkan)
- 🟡 **KUNING**: Tidak Aktif Lapor (jarang/kadang lapor)
- 🔴 **MERAH**: Tidak Pernah Lapor

---

## 💾 Struktur Database

### 1. Tabel `perusahaan`
```sql
CREATE TABLE perusahaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nib VARCHAR(50) UNIQUE NOT NULL COMMENT 'Nomor Induk Berusaha',
    nama_perusahaan VARCHAR(255) NOT NULL,
    nomor_telp VARCHAR(20),
    email VARCHAR(100),
    alamat TEXT,
    kecamatan VARCHAR(100),
    kelurahan VARCHAR(100),
    kab_kota VARCHAR(100),
    provinsi VARCHAR(100),
    skala_risiko ENUM('Rendah', 'Menengah Rendah', 'Menengah Tinggi', 'Tinggi'),
    kbli_kode VARCHAR(10),
    kbli_deskripsi TEXT,
    status_pelaporan ENUM('HIJAU', 'KUNING', 'MERAH') DEFAULT 'MERAH',
    jumlah_laporan INT DEFAULT 0,
    terakhir_lapor DATE NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nib (nib),
    INDEX idx_status (status_pelaporan),
    INDEX idx_terakhir_lapor (terakhir_lapor)
);
```

### 2. Tabel `laporan_lkpm`
```sql
CREATE TABLE laporan_lkpm (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_laporan VARCHAR(100) UNIQUE NOT NULL,
    nib VARCHAR(50) NOT NULL,
    tanggal_laporan DATE NOT NULL,
    periode_laporan VARCHAR(20) NOT NULL COMMENT 'Semester I/II, Triwulan 1-4',
    tahun_laporan YEAR NOT NULL,
    modal_kerja_sebelum DECIMAL(15,2) DEFAULT 0,
    modal_tetap_sebelum DECIMAL(15,2) DEFAULT 0,
    modal_kerja_pelaporan DECIMAL(15,2) DEFAULT 0,
    modal_tetap_pelaporan DECIMAL(15,2) DEFAULT 0,
    tenaga_kerja_laki INT DEFAULT 0,
    tenaga_kerja_wanita INT DEFAULT 0,
    status_laporan ENUM('DRAFT', 'TERKIRIM') DEFAULT 'DRAFT',
    catatan_permasalahan TEXT,
    nama_petugas VARCHAR(100),
    jabatan_petugas VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nib) REFERENCES perusahaan(nib) ON DELETE CASCADE,
    INDEX idx_nib (nib),
    INDEX idx_periode (periode_laporan, tahun_laporan),
    INDEX idx_tanggal (tanggal_laporan)
);
```

### 3. Tabel `notifikasi_log`
```sql
CREATE TABLE notifikasi_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    triwulan INT NOT NULL COMMENT '1-4',
    tahun YEAR NOT NULL,
    tanggal_kirim DATE NOT NULL,
    jumlah_perusahaan_belum_lapor INT DEFAULT 0,
    status ENUM('PENDING', 'SENT', 'FAILED') DEFAULT 'PENDING',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Tabel `upload_history`
```sql
CREATE TABLE upload_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipe_upload ENUM('PERUSAHAAN', 'LKPM') NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    jumlah_data INT DEFAULT 0,
    jumlah_duplikat INT DEFAULT 0,
    status ENUM('SUCCESS', 'PARTIAL', 'FAILED') DEFAULT 'SUCCESS',
    error_log TEXT,
    uploaded_by VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.1+
- Composer
- MySQL/PostgreSQL
- Git

### Langkah Instalasi

#### 1. Clone & Install Dependencies
```bash
# Clone repository
git clone https://github.com/yourusername/lkpm-sorter.git
cd lkpm-sorter

# Install CodeIgniter 4 & dependencies
composer create-project codeigniter4/appstarter .
composer require phpoffice/phpspreadsheet
composer require firebase/php-jwt
```

#### 2. Konfigurasi Database
Edit `app/Config/Database.php`:
```php
public array $default = [
    'DSN'      => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'lkpm_sorter',
    'DBDriver' => 'MySQLi',
    'DBPrefix' => '',
    'pConnect' => false,
    'DBDebug'  => true,
    'charset'  => 'utf8mb4',
    'DBCollat' => 'utf8mb4_general_ci',
];
```

#### 3. Environment Setup
Rename `env` menjadi `.env`, lalu edit:
```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = lkpm_sorter
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
```

#### 4. Jalankan Migrasi
```bash
php spark migrate:create create_perusahaan_table
php spark migrate:create create_laporan_lkpm_table
php spark migrate:create create_notifikasi_log_table
php spark migrate:create create_upload_history_table

# Jalankan migrasi
php spark migrate
```

#### 5. Jalankan Aplikasi
```bash
php spark serve
```
Buka browser: `http://localhost:8080`

---

## 📁 Struktur Aplikasi CodeIgniter 4

```
app/
├── Config/
│   ├── Routes.php          # Routing aplikasi
│   ├── Email.php           # Konfigurasi email notifikasi
│   └── Cron.php            # Job scheduler config
├── Controllers/
│   ├── Home.php            # Dashboard utama
│   ├── UploadController.php    # Upload Excel
│   ├── PerusahaanController.php # CRUD perusahaan
│   └── LaporanController.php    # Laporan & statistik
├── Models/
│   ├── PerusahaanModel.php
│   ├── LaporanLkpmModel.php
│   ├── NotifikasiLogModel.php
│   └── UploadHistoryModel.php
├── Views/
│   ├── dashboard.php       # Dashboard dengan visualisasi
│   ├── upload_perusahaan.php
│   ├── upload_lkpm.php
│   └── laporan_tahunan.php
├── Libraries/
│   ├── ExcelProcessor.php  # Handle PhpSpreadsheet
│   └── StatusCalculator.php # Logic sortir status
└── Commands/
    └── NotifikasiCron.php  # Cron job notifikasi
```

---

## ✨ Fitur Utama

### 1. Upload Excel Perusahaan
**File:** `app/Controllers/UploadController.php`

Fitur:
- Upload file Excel (.xlsx, .xls)
- Validasi format & kolom wajib
- Deteksi duplikat berdasarkan NIB
- Insert bulk dengan transaction
- Progress bar loading

### 2. Upload Excel LKPM
**File:** `app/Controllers/UploadController.php`

Fitur:
- Upload file Excel LKPM
- Deteksi duplikat berdasarkan ID_LAPORAN
- Auto-update status perusahaan
- Validasi NIB (perusahaan harus exist)
- Log duplikat ke database

### 3. Sortir Status Otomatis
**Logic di:** `app/Libraries/StatusCalculator.php`

Algoritma:
```
HIJAU: 
- Lapor minimal 3x dalam 12 bulan terakhir
- Atau lapor 2x berturut-turut di semester terakhir

KUNING:
- Lapor 1-2x dalam 12 bulan terakhir
- Atau tidak lapor >6 bulan tapi pernah lapor

MERAH:
- Tidak pernah lapor sama sekali
- Atau tidak lapor >12 bulan
```

### 4. Notifikasi Otomatis
**File:** `app/Commands/NotifikasiCron.php`

Setup Cron Job (Linux/Mac):
```bash
# Edit crontab
crontab -e

# Tambahkan (cek setiap jam di tanggal 1-5):
0 */1 * * * cd /path/to/project && php spark notifikasi:kirim
```

Fitur:
- Cek tanggal 1-5 setiap triwulan
- Query perusahaan belum lapor di triwulan berjalan
- Kirim email notifikasi batch
- Log ke database

### 5. Dashboard Visualisasi
**File:** `app/Views/dashboard.php`

Komponen:
- Card statistik (Total, Hijau, Kuning, Merah)
- Chart pie status perusahaan
- Tabel perusahaan dengan filter warna
- Export to Excel/PDF

### 6. Laporan Akhir Tahun
**File:** `app/Controllers/LaporanController.php`

Laporan mencakup:
- Total perusahaan per status
- Daftar perusahaan yang konsisten lapor (Hijau)
- Daftar perusahaan yang jarang lapor (Kuning)
- Daftar perusahaan yang tidak pernah lapor (Merah)
- Grafik tren pelaporan per bulan
- Export PDF dengan branding

---

## 🌐 Deployment (Gratis)

### Option 1: Railway.app (Recommended)
```bash
# Install Railway CLI
npm i -g @railway/cli

# Login & deploy
railway login
railway init
railway up
```

**Fitur Gratis:**
- 500 jam/bulan
- PostgreSQL included
- Auto SSL
- Custom domain

### Option 2: Render.com
1. Push ke GitHub
2. Connect repo di Render.com
3. Pilih "Web Service"
4. Build Command: `composer install`
5. Start Command: `php spark serve --host=0.0.0.0 --port=$PORT`

**Database:** Gunakan Supabase (PostgreSQL gratis 500MB)

### Option 3: InfinityFree (PHP Hosting)
- Upload via FTP
- Import database via phpMyAdmin
- Edit `.env` sesuai hosting

---

## 🤖 Mode AI/ML (Opsional)

### Fitur Tambahan dengan AI:
1. **Prediksi Risiko Tidak Lapor**
   - Model: Random Forest
   - Fitur: Riwayat laporan, skala risiko, lokasi
   - Output: Probabilitas tidak lapor di triwulan depan

2. **Deteksi Anomali Data**
   - Deteksi data modal kerja/tetap tidak wajar
   - Flag laporan mencurigakan

3. **Clustering Pola Laporan**
   - Kelompokkan perusahaan berdasarkan pola
   - Rekomendasi strategi follow-up

### Setup Python Microservice (Gratis)
Deploy di Render.com (Free tier):

**File:** `ml_service/app.py` (Flask)
```python
from flask import Flask, request, jsonify
import pandas as pd
from sklearn.ensemble import RandomForestClassifier

app = Flask(__name__)

@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    # Load model & predict
    return jsonify({'risk_score': 0.75})

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
```

Panggil dari CodeIgniter:
```php
$client = \Config\Services::curlrequest();
$response = $client->post('https://your-ml-service.onrender.com/predict', [
    'json' => $data
]);
```

---

## 📊 Estimasi Performa

| Metrik | Free Tier | Rekomendasi |
|--------|-----------|-------------|
| Max Perusahaan | 50,000 | Caching + Index |
| Max Laporan/tahun | 200,000 | Partisi tabel per tahun |
| Upload Speed | ~500 rows/detik | Batch insert 1000 |
| Notifikasi Email | 100/hari (SMTP gratis) | Brevo.com 300/hari |

---

## 🔒 Keamanan

1. **CSRF Protection**: Built-in CodeIgniter
2. **Input Validation**: Rules per controller
3. **SQL Injection**: Query Builder CI4
4. **File Upload**: Whitelist extension, max size
5. **Authentication**: JWT token

---

## 📝 Lisensi & Support

- Framework: CodeIgniter 4 (MIT License)
- Excel Library: PhpSpreadsheet (MIT License)
- Gratis untuk komersial & personal

**Komunitas Indonesia:**
- Forum: https://forum.codeigniter.com/
- Facebook Group: CodeIgniter Indonesia
- GitHub: https://github.com/codeigniter4/CodeIgniter4

---

## 🎯 Next Steps

1. Implementasi code sesuai struktur di atas
2. Customize UI dengan AdminLTE (gratis) atau Tailwind CSS
3. Setup cron job untuk notifikasi
4. Testing dengan data sample
5. Deploy ke Railway/Render
6. (Opsional) Integrasikan ML service

**Estimasi Waktu Develop:** 2-3 minggu untuk 1 developer

---

*Dibuat: 08 Januari 2026*  
*Framework: CodeIgniter 4.6.4*  
*Database: MySQL/PostgreSQL*  
*Hosting: Railway/Render (Free Tier)*