<div align="center">
  <h1>🖥️ Kasyntra</h1>
  <p><strong>Kasir Sentral — Sistem Point of Sale (POS) Modern</strong></p>
  
  <p>
    <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Vite-7.3-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  </p>
</div>

---

## 📋 Daftar Isi

- [Tentang Project](#-tentang-project)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Prerequisites](#-prerequisites)
- [Instalasi](#-instalasi)
- [Penggunaan](#-penggunaan)
- [Struktur Folder](#-struktur-folder)
- [Screenshots](#-screenshots)
- [Kontribusi](#-kontribusi)
- [Author](#-author)
- [License](#-license)

---

## 🎯 Tentang Project

**Kasyntra** adalah aplikasi Point of Sale (POS) berbasis web yang dibangun dengan Laravel 11. Aplikasi ini dirancang untuk membantu bisnis retail dalam mengelola penjualan, inventaris, dan pelaporan dengan antarmuka yang modern dan responsif.

Nama **Kasyntra** berasal dari kata "Kasir" dan "Sentral" yang mencerminkan fungsi aplikasi sebagai pusat pengelolaan kasir yang terintegrasi.

---

## ✨ Fitur Utama

### 🔐 Autentikasi & Otorisasi
- Login/Register dengan sistem role-based (Admin & Kasir)
- Password reset via email
- Session management yang aman

### 📦 Manajemen Produk
- CRUD produk lengkap dengan foto
- Pengelompokan berdasarkan kategori
- Manajemen SKU dan harga
- Upload multiple foto produk

### 🏷️ Manajemen Kategori
- Kategori dengan warna dan ikon custom
- Jumlah produk per kategori

### 📊 Manajemen Stok
- Monitoring stok real-time
- Filter stok rendah/habis
- Riwayat perubahan stok
- Update stok dengan keterangan

### 🛒 Point of Sale (POS)
- Transaksi penjualan cepat
- Pencarian produk real-time
- Multiple metode pembayaran (Tunai, Debit, Kredit, QRIS)
- Perhitungan diskon otomatis
- Cetak struk transaksi

### 📈 Laporan & Analitik
- Dashboard dengan statistik penjualan
- Grafik tren penjualan 7 hari
- Distribusi metode pembayaran
- Produk terlaris
- Performa kasir

### 📤 Export Data
- Export ke Excel (.xlsx)
- Export ke PDF
- Laporan penjualan, produk terlaris, dan stok

### 🔔 Notifikasi Sistem
- Notifikasi stok hampir habis
- Notifikasi produk terlaris
- Notifikasi transaksi baru
- Tandai sudah dibaca

### 🎨 UI/UX
- Glassmorphism design
- Dark mode support
- Fully responsive (Desktop, Tablet, Mobile)
- Animated background orbs
- Smooth transitions

### 👥 Manajemen Kasir
- CRUD data kasir
- Reset password kasir
- Monitoring performa kasir

---

## 💻 Tech Stack

### Backend
| Technology | Description |
|------------|-------------|
| [Laravel 11](https://laravel.com/) | PHP Framework |
| [PHP 8.2](https://php.net/) | Programming Language |
| [MySQL 8.0](https://mysql.com/) | Database |
| [Eloquent ORM](https://laravel.com/docs/eloquent) | Object-Relational Mapping |

### Frontend
| Technology | Description |
|------------|-------------|
| Custom CSS | Glassmorphism Design System |
| [Bootstrap Icons](https://icons.getbootstrap.com/) | Icon Library |
| [Alpine.js](https://alpinejs.dev/) | Lightweight JS Framework |
| [Chart.js](https://www.chartjs.org/) | Chart Library |
| [Figtree Font](https://fonts.google.com/specimen/Figtree) | Typography |

### Build Tools
| Technology | Description |
|------------|-------------|
| [Vite](https://vitejs.dev/) | Frontend Build Tool |
| [npm](https://www.npmjs.com/) | Package Manager (JS) |
| [Composer](https://getcomposer.org/) | Package Manager (PHP) |

### Libraries
| Package | Description |
|---------|-------------|
| [Laravel Excel](https://laravel-excel.com/) | Excel Export |
| [DomPDF](https://github.com/dompdf/dompdf) | PDF Export |
| [Faker](https://github.com/fzaninotto/Faker) | Dummy Data Generator |

---

## 📋 Prerequisites

Sebelum menginstal, pastikan Anda memiliki:

- **PHP** >= 8.2
- **Composer** >= 2.0
- **Node.js** >= 18.x
- **npm** >= 9.x
- **MySQL** >= 8.0
- **XAMPP** / **Laragon** / **WAMP** (untuk local development)

---

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/kasyntra.git
cd kasyntra
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Setup Environment

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasyntra
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi & Seeder

```bash
# Jalankan migrasi
php artisan migrate

# Jalankan seeder (opsional - untuk data dummy)
php artisan db:seed
```

### 6. Storage Link

```bash
php artisan storage:link
```

### 7. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 8. Jalankan Server

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

---

## 📖 Penggunaan

### Default Credentials

#### Admin
- **Email**: admin@kasyntra.com
- **Password**: password

#### Kasir
- **Email**: kasir@kasyntra.com
- **Password**: password

### Fitur Admin
- Dashboard dengan statistik lengkap
- Manajemen produk, kategori, stok
- Melihat semua transaksi
- Manajemen kasir
- Laporan dan export data
- Notifikasi sistem

### Fitur Kasir
- Dashboard dengan statistik personal
- Melakukan transaksi penjualan
- Melihat riwayat transaksi sendiri
- Laporan harian

---

## 📁 Struktur Folder

```
kasyntra/
├── app/
│   ├── Console/           # Artisan Commands
│   ├── Exports/           # Excel/PDF Export Classes
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/     # Admin Controllers
│   │   │   ├── Auth/      # Authentication Controllers
│   │   │   └── Kasir/     # Kasir Controllers
│   │   └── Middleware/    # Custom Middleware
│   ├── Models/            # Eloquent Models
│   └── Providers/         # Service Providers
├── database/
│   ├── migrations/        # Database Migrations
│   └── seeders/           # Database Seeders
├── resources/
│   ├── views/
│   │   ├── admin/         # Admin Views
│   │   ├── auth/          # Authentication Views
│   │   ├── kasir/         # Kasir Views
│   │   └── layouts/       # Layout Templates
│   └── js/                # JavaScript Files
├── routes/
│   └── web.php            # Web Routes
├── public/                # Public Assets
└── storage/               # Storage (logs, cache, etc)
```

---

## 📸 Screenshots

### Login Page
![Login Page](https://via.placeholder.com/800x450/7c3aed/ffffff?text=Login+Page)

### Admin Dashboard
![Admin Dashboard](https://via.placeholder.com/800x450/7c3aed/ffffff?text=Admin+Dashboard)

### Kasir Dashboard
![Kasir Dashboard](https://via.placeholder.com/800x450/0891b2/ffffff?text=Kasir+Dashboard)

### Point of Sale
![POS](https://via.placeholder.com/800x450/0891b2/ffffff?text=Point+of+Sale)

### Laporan
![Laporan](https://via.placeholder.com/800x450/7c3aed/ffffff?text=Laporan+Analitik)

---

## 🤝 Kontribusi

Kontribusi sangat diperbolehkan! Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 👨‍💻 Author

**Roja Firmanda**
- GitHub: [@rojafirmanda](https://github.com/rojafirmanda)
- LinkedIn: [Roja Firmanda](https://linkedin.com/in/rojafirmanda)
- Email: firmandaroja996@gmail.com

---

## 📝 License

Project ini dilisensikan di bawah [MIT License](LICENSE).

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/) - The PHP Framework
- [Bootstrap Icons](https://icons.getbootstrap.com/) - Icon Library
- [Chart.js](https://www.chartjs.org/) - Chart Library
- [Vite](https://vitejs.dev/) - Build Tool

---

<div align="center">
  <p>Made with ❤️ using Laravel 11</p>
  <p>© 2026 Kasyntra. All Rights Reserved.</p>
</div>