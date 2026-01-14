#  My Pretty Blog - Aplikasi Blog Laravel

## Fitur Utama

### Halaman Publik
-  **Beranda**: Menampilkan daftar artikel dengan pagination
-  **Detail Artikel**: Membaca artikel lengkap
-  **Desain Responsif**: Tampilan yang menarik dengan warna pink, lavender, dan pastel

### Panel Admin
-  **Sistem Login**: Autentikasi untuk admin
-  **Dashboard**: Menampilkan statistik dan artikel terbaru
-  **Tambah Artikel**: Form untuk membuat artikel baru
- **Edit Artikel**: Mengubah artikel yang sudah ada
-  **Hapus Artikel**: Menghapus artikel
- *Kelola Artikel**: Melihat daftar semua artikel dengan pagination

## 🚀 Cara Instalasi

### 1. Clone Repository

```bash
git clone 
cd blog-app
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```


### 4. Migrasi dan Seeder

```bash
php artisan migrate
php artisan db:seed
```

### 5. Jalankan Server

```bash
php artisan serve
```

Aplikasi dapat diakses di: `http://localhost:8000`

login

- **Email**: admin@blog.com
- **Password**: admin123



## Catatan Pengembangan

- Kode ditulis dengan rapi dan terstruktur
- Setiap controller memiliki komentar yang jelas
- Validation pada form input



