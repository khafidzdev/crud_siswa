# 📚 Aplikasi CRUD Data Siswa

Aplikasi manajemen data siswa berbasis web menggunakan **Laravel 13** dengan fitur tambah, edit, hapus, dan tampilkan data siswa.

---

## 🧰 Prasyarat

Pastikan perangkat kamu sudah terinstal:

| Kebutuhan | Versi Minimum |
|-----------|--------------|
| PHP | ^8.3 |
| Composer | ^2.x |
| MySQL | ^5.7 / ^8.x |
| Git | Terbaru |

---

## 🚀 Langkah Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo
```

> Ganti `https://github.com/username/nama-repo.git` dengan URL repository yang sebenarnya.

---

### 2. Install Dependensi PHP

```bash
composer install
```

---

### 3. Salin File Konfigurasi Environment

```bash
cp .env.example .env
```

---

### 4. Generate Application Key

```bash
php artisan key:generate
```

---

### 5. Konfigurasi Database

Buka file `.env` lalu sesuaikan bagian berikut dengan pengaturan database lokal kamu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_siswa
DB_USERNAME=root
DB_PASSWORD=
```

> Pastikan database `crud_siswa` sudah dibuat di MySQL sebelum menjalankan migrasi.

Buat database (jika belum ada):

```sql
CREATE DATABASE crud_siswa;
```

---

### 6. Jalankan Migrasi Database

```bash
php artisan migrate
```

---

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://127.0.0.1:8000**

---

## 🗂️ Fitur Aplikasi

| Halaman | URL | Deskripsi |
|---------|-----|-----------|
| Dashboard | `/` | Menampilkan statistik total siswa |
| Data Siswa | `/siswa` | Menampilkan daftar seluruh siswa |
| Tambah Siswa | `/siswa/tambah` | Formulir tambah data siswa baru |
| Edit Siswa | `/siswa/edit/{id}` | Formulir edit data siswa |
| Hapus Siswa | `/siswa/hapus/{id}` | Menghapus data siswa |

---

## 📁 Struktur Utama

```
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   └── SiswaController.php
│   └── Models/
│       └── Siswa.php
├── database/
│   └── migrations/
│       └── ..._create_siswas_table.php
├── resources/views/
│   ├── dashboard/
│   │   ├── Dashboard.blade.php
│   │   └── siswa/
│   │       ├── Siswa.blade.php
│   │       ├── TambahSiswa.blade.php
│   │       └── EditSiswa.blade.php
│   └── templates/
│       └── dashboard.blade.php
└── routes/
    └── web.php
```

---

## 🛠️ Teknologi yang Digunakan

- **[Laravel 13](https://laravel.com/)** — PHP Framework
- **MySQL** — Database
- **Bootstrap / Voler Admin Template** — Frontend UI
- **Blade** — Template Engine

---

## 📝 Catatan

- Aplikasi menggunakan kolom `nisn` yang bersifat **unik**, pastikan tidak ada duplikasi NISN saat menambah atau mengedit data.
- Jika terjadi error `Session table not found`, jalankan:
  ```bash
  php artisan migrate
  ```
  karena aplikasi menggunakan `SESSION_DRIVER=database`.
