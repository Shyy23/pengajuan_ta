# Sistem Pengajuan Tugas Akhir

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-9.x-FF2D20?style=flat-square&logo=laravel" alt="Laravel 9.x">
  <img src="https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php" alt="PHP 8.0+">
  <img src="https://img.shields.io/badge/Vite-4.x-646CFF?style=flat-square&logo=vite" alt="Vite 4.x">
  <img src="https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL">
</p>

## 📋 Deskripsi

Aplikasi web untuk manajemen pengajuan Tugas Akhir (TA) mahasiswa, dibangun dengan Laravel 9 dan Vite.

---

## 📦 Persyaratan Sistem

Pastikan Anda sudah menginstall software berikut:

| Software     | Versi Minimum        | Keterangan                                                                             |
| ------------ | -------------------- | -------------------------------------------------------------------------------------- |
| **PHP**      | 8.0.2+               | Dengan ekstensi: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML |
| **Composer** | 2.x                  | Package manager PHP                                                                    |
| **Node.js**  | 16.x+                | Untuk build assets                                                                     |
| **NPM**      | 8.x+                 | Atau gunakan Yarn                                                                      |
| **MySQL**    | 5.7+ / MariaDB 10.3+ | Database server                                                                        |
| **XAMPP**    | 8.x                  | (Opsional) Untuk environment lokal yang sudah include Apache + MySQL + PHP             |

---

## 🚀 Panduan Instalasi Development

### 1️⃣ Clone Repository

```bash
git clone https://github.com/username/pengajuan_ta.git
cd pengajuan_ta
```

### 2️⃣ Install Dependencies PHP

```bash
composer install
```

### 3️⃣ Install Dependencies Node.js

```bash
npm install
```

### 4️⃣ Setup Environment

Copy file environment dan generate application key:

```bash
# Windows (Command Prompt)
copy .env.example .env

# Windows (PowerShell)
Copy-Item .env.example .env

# Linux/macOS
cp .env.example .env
```

Kemudian generate application key:

```bash
php artisan key:generate
```

### 5️⃣ Konfigurasi Database

Buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengajuan_ta
DB_USERNAME=root
DB_PASSWORD=
```

> **Catatan:** Jika menggunakan XAMPP, pastikan service MySQL sudah berjalan.

### 6️⃣ Buat Database

Buat database baru dengan nama `pengajuan_ta` melalui phpMyAdmin atau command line:

```sql
CREATE DATABASE pengajuan_ta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau melalui command line MySQL:

```bash
mysql -u root -p -e "CREATE DATABASE pengajuan_ta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7️⃣ Jalankan Migration

```bash
php artisan migrate
```

### 8️⃣ Jalankan Seeder (Opsional)

Untuk mengisi data awal (termasuk user default):

```bash
php artisan db:seed
```

Atau jalankan migration dan seeder sekaligus:

```bash
php artisan migrate:fresh --seed
```

### 9️⃣ Buat Symbolic Link Storage

```bash
php artisan storage:link
```

---

## 🖥️ Menjalankan Aplikasi

### Development Mode

Buka **2 terminal** terpisah:

**Terminal 1 - Laravel Server:**

```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

**Terminal 2 - Vite Dev Server:**

```bash
npm run dev
```

Vite akan berjalan di: `http://localhost:5173`

### Menggunakan XAMPP

Jika menggunakan XAMPP, cukup jalankan Vite saja:

```bash
npm run dev
```

Kemudian akses melalui: `http://localhost/pengajuan_ta/public`

---

## 📁 Struktur Folder Penting

```
pengajuan_ta/
├── app/
│   ├── Http/Controllers/     # Controller aplikasi
│   ├── Models/               # Model Eloquent
│   └── ...
├── config/                   # File konfigurasi
├── database/
│   ├── migrations/           # File migration database
│   └── seeders/              # File seeder
├── public/                   # Entry point & assets public
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Stylesheet
│   └── js/                   # JavaScript
├── routes/
│   ├── web.php              # Routes web
│   └── api.php              # Routes API
├── storage/                  # File uploads & cache
└── .env                      # Environment configuration
```

---

## 🔧 Perintah Artisan Berguna

| Perintah                       | Deskripsi                                   |
| ------------------------------ | ------------------------------------------- |
| `php artisan serve`            | Menjalankan development server              |
| `php artisan migrate`          | Jalankan migration                          |
| `php artisan migrate:rollback` | Rollback migration terakhir                 |
| `php artisan migrate:fresh`    | Drop semua table & jalankan ulang migration |
| `php artisan db:seed`          | Jalankan seeder                             |
| `php artisan tinker`           | Masuk ke Laravel REPL                       |
| `php artisan route:list`       | Lihat daftar routes                         |
| `php artisan cache:clear`      | Hapus cache aplikasi                        |
| `php artisan config:clear`     | Hapus cache config                          |
| `php artisan view:clear`       | Hapus cache view                            |
| `php artisan optimize:clear`   | Hapus semua cache                           |

---

## 🧪 Testing

Jalankan unit testing:

```bash
php artisan test
```

Atau menggunakan PHPUnit:

```bash
./vendor/bin/phpunit
```

---

## 📦 Build untuk Production

```bash
npm run build
```

Hasil build akan ada di folder `public/build/`.

---

## 🐛 Troubleshooting

### Error: "Class not found"

```bash
composer dump-autoload
```

### Error: "The key ... could not be parsed"

```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1045] Access denied"

Periksa kredensial database di file `.env`

### Error: File permission (Linux/macOS)

```bash
chmod -R 775 storage bootstrap/cache
```

### Perubahan .env tidak terdeteksi

```bash
php artisan config:clear
php artisan cache:clear
```

---

## 🤝 Kontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/fitur-baru`)
3. Commit perubahan (`git commit -m 'Menambahkan fitur baru'`)
4. Push ke branch (`git push origin feature/fitur-baru`)
5. Buat Pull Request

---

## 📄 Lisensi

Project ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).

---

## 📞 Kontak

Jika ada pertanyaan atau kendala, silakan buka issue di repository ini.
