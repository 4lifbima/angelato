<p align="center">
  <img src="assets/icon.webp" alt="Angelato Logo" width="120" height="120">
</p>

<h1 align="center">🍽️ ANGELATO</h1>
<h3 align="center">Sistem E-Bisnis Rumah Makan</h3>

<p align="center">
  <strong>Aplikasi web modern untuk manajemen rumah makan dengan fitur lengkap dari pemesanan hingga pelaporan.</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version">
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL Version">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📑 Daftar Isi

- [Tentang Aplikasi](#-tentang-aplikasi)
- [Fitur Utama](#-fitur-utama)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Struktur Direktori](#-struktur-direktori)
- [Database Schema](#-database-schema)
- [Panduan Penggunaan](#-panduan-penggunaan)
  - [Panel Admin](#panel-admin)
  - [Halaman Pelanggan](#halaman-pelanggan)
- [API & Integrasi](#-api--integrasi)
- [Screenshot](#-screenshot)
- [Kontribusi](#-kontribusi)
- [Developer](#-developer)

---

## 🍕 Tentang Aplikasi

**ANGELATO** adalah sistem e-bisnis berbasis web yang dirancang khusus untuk membantu operasional rumah makan dalam mengelola menu, pesanan, pembayaran, dan laporan bisnis secara efisien. Aplikasi ini menyediakan antarmuka yang modern dan responsif untuk admin/kasir serta pelanggan.

### Highlight Fitur:
- ✅ **Self-Ordering System** - Pelanggan dapat memesan langsung dari browser
- ✅ **Real-time Stock Management** - Manajemen stok otomatis dengan trigger database
- ✅ **Multi-Payment Support** - Cash, QRIS, Transfer Bank, E-Wallet
- ✅ **Loyalty Program** - Diskon 5% untuk pelanggan yang sudah memesan 5x atau lebih
- ✅ **WhatsApp Integration** - Notifikasi struk pesanan via WhatsApp (Fonnte)
- ✅ **Comprehensive Reports** - Export laporan ke PDF dan Excel

---

## ✨ Fitur Utama

### 🔐 Sistem Autentikasi
| Fitur | Deskripsi |
|-------|-----------|
| Login Admin/Kasir | Akses dashboard berdasarkan role |
| Session Management | Keamanan sesi dengan PHP Session |
| Password Hashing | Enkripsi password dengan `password_hash()` |

### 📊 Dashboard Admin
| Fitur | Deskripsi |
|-------|-----------|
| Statistik Overview | Total pesanan, pendapatan, menu, dan ulasan |
| Pesanan Terbaru | Monitoring 10 pesanan terakhir secara real-time |
| Quick Navigation | Akses cepat ke semua fitur melalui sidebar |

### 🍔 Manajemen Menu
| Fitur | Deskripsi |
|-------|-----------|
| CRUD Menu | Tambah, edit, hapus menu makanan & minuman |
| Kategori Menu | Filter berdasarkan Makanan atau Minuman |
| Manajemen Stok | Pengaturan stok dan status ketersediaan |
| Harga Pokok | Tracking harga pokok untuk kalkulasi profit |
| URL Gambar | Support URL gambar eksternal untuk foto menu |

### 🛒 Manajemen Pesanan
| Fitur | Deskripsi |
|-------|-----------|
| Multi Jenis Pesanan | Dine-in, Take Away, Catering |
| Update Status | Diproses → Selesai / Dibatalkan |
| Detail Pesanan | Lihat informasi lengkap setiap pesanan |
| Filter Pesanan | Filter berdasarkan status dan tanggal |
| Auto Stock Update | Stok otomatis berkurang saat pesanan selesai |

### 💳 Manajemen Pembayaran
| Fitur | Deskripsi |
|-------|-----------|
| Multi Metode | Cash, QRIS, Transfer Bank, E-Wallet |
| PPN Otomatis | Kalkulasi PPN 10% otomatis |
| Loyalty Discount | Diskon 5% untuk pelanggan loyal (≥5 pesanan) |
| History Pembayaran | Rekap seluruh transaksi pembayaran |

### ⭐ Manajemen Ulasan
| Fitur | Deskripsi |
|-------|-----------|
| Rating System | Rating 1-5 bintang dari pelanggan |
| Komentar | Feedback tertulis dari pelanggan |
| Statistik Rating | Distribusi dan rata-rata rating |

### 📈 Laporan & Export
| Fitur | Deskripsi |
|-------|-----------|
| Laporan Menu | Penjualan per menu dengan kalkulasi profit |
| Laporan Pesanan | Detail seluruh pesanan dalam periode |
| Laporan Pembayaran | Rekap metode pembayaran |
| Laporan Ulasan | Analisis kepuasan pelanggan |
| Export PDF | Generate laporan format PDF (DomPDF) |
| Export Excel | Generate laporan format Excel (PhpSpreadsheet) |
| Cetak Langsung | Print laporan dari browser |

### 👥 Interface Pelanggan
| Fitur | Deskripsi |
|-------|-----------|
| Katalog Menu | Browse menu dengan gambar dan harga |
| Filter & Search | Cari dan filter menu berdasarkan kategori |
| Keranjang Belanja | Shopping cart dengan update jumlah |
| Checkout | Form pemesanan dengan validasi |
| Riwayat Pesanan | Lihat pesanan berdasarkan nomor HP |
| Beri Ulasan | Submit rating dan komentar |

### ⚙️ Pengaturan
| Fitur | Deskripsi |
|-------|-----------|
| Nama Restoran | Kustomisasi nama rumah makan |
| Token WhatsApp | Konfigurasi Fonnte untuk notifikasi |

---

## 🛠 Teknologi yang Digunakan

### Backend
| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| **PHP** | 8.3+ | Server-side scripting |
| **MySQL** | 8.0+ | Database management system |
| **MySQLi** | - | Database connectivity |

### Frontend
| Teknologi | Versi | Fungsi |
|-----------|-------|--------|
| **HTML5** | - | Struktur halaman web |
| **TailwindCSS** | 3.x (CDN) | Styling dan responsive design |
| **Font Awesome** | 6.4+ | Ikon dan simbol |
| **JavaScript** | ES6+ | Interaktivitas client-side |

### Library & Dependencies
| Package | Versi | Fungsi |
|---------|-------|--------|
| **dompdf/dompdf** | ^3.1 | Generate laporan PDF |
| **phpoffice/phpspreadsheet** | ^5.2 | Generate laporan Excel |

### External Services
| Service | Fungsi |
|---------|--------|
| **Fonnte API** | Integrasi WhatsApp untuk notifikasi |

---

## 📋 Persyaratan Sistem

### Minimum Requirements
- **Web Server**: Apache 2.4+ atau Nginx 1.18+
- **PHP**: Version 8.0 atau lebih tinggi
- **MySQL**: Version 8.0 atau MariaDB 10.4+
- **Composer**: Version 2.0+
- **Browser**: Chrome, Firefox, Safari, Edge (versi terbaru)

### PHP Extensions Required
```
- mysqli
- pdo_mysql
- mbstring
- gd
- zip
- curl
- xml
```

### Recommended
- **Laragon** (untuk Windows) - sudah termasuk Apache, PHP, MySQL
- **XAMPP** atau **MAMP** sebagai alternatif
- **Memory**: Minimal 512MB RAM untuk PHP

---

## 🚀 Instalasi

### Langkah 1: Clone atau Download Repository
```bash
# Clone repository
git clone https://github.com/4lifbima/angelato.git

# Atau download ZIP dan extract ke folder web server
```

### Langkah 2: Pindahkan ke Direktori Web Server
```bash
# Untuk Laragon
mv angelato c:/laragon/www/

# Untuk XAMPP
mv angelato c:/xampp/htdocs/
```

### Langkah 3: Install Dependencies
```bash
cd angelato
composer install
```

### Langkah 4: Setup Database

#### Opsi A: Import File SQL (Recommended)
1. Buat database baru dengan nama `angelato_db`
2. Import file `angelato_db.sql` melalui phpMyAdmin atau command line:
```bash
mysql -u root -p angelato_db < angelato_db.sql
```

#### Opsi B: Menggunakan Setup Script
1. Buat database baru dengan nama `angelato_db`
2. Import file `setup_database.sql`:
```bash
mysql -u root -p angelato_db < setup_database.sql
```

### Langkah 5: Konfigurasi Database
Edit file `config/database.php` sesuai pengaturan database Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Username database
define('DB_PASS', '');            // Password database
define('DB_NAME', 'angelato_db'); // Nama database
```

### Langkah 6: Akses Aplikasi
Buka browser dan akses:
- **Halaman Login**: `http://localhost/angelato/`
- **Dashboard Admin**: `http://localhost/angelato/admin/`
- **Halaman Pelanggan**: `http://localhost/angelato/customer/`

### Default Login Credentials
| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@angelato.com` | `admin123` |
| Kasir | `kasir1@angelato.com` | `admin123` |
| Kasir | `kasir2@angelato.com` | `admin123` |

> ⚠️ **PENTING**: Segera ubah password default setelah instalasi pertama!

---

## 📁 Struktur Direktori

```
angelato/
├── 📂 admin/                    # Panel Admin/Kasir
│   ├── 📂 includes/             # Include files
│   │   └── modal-keluar.php     # Modal konfirmasi logout
│   ├── export_excel.php         # Export laporan ke Excel
│   ├── export_pdf.php           # Export laporan ke PDF
│   ├── index.php                # Dashboard admin
│   ├── laporan.php              # Halaman laporan
│   ├── logout.php               # Proses logout
│   ├── menu.php                 # Kelola menu
│   ├── pembayaran.php           # Kelola pembayaran
│   ├── pengaturan.php           # Pengaturan sistem
│   ├── pesanan.php              # Kelola pesanan
│   └── ulasan.php               # Kelola ulasan
│
├── 📂 assets/                   # Asset statis
│   └── icon.webp                # Logo/icon aplikasi
│
├── 📂 config/                   # Konfigurasi
│   └── database.php             # Koneksi database & helper functions
│
├── 📂 customer/                 # Interface Pelanggan
│   ├── index.php                # Katalog menu
│   ├── keranjang.php            # Shopping cart & checkout
│   └── riwayat.php              # Riwayat pesanan & feedback
│
├── 📂 includes/                 # Global includes (optional)
│
├── 📂 vendor/                   # Composer dependencies
│
├── .gitignore                   # Git ignore rules
├── angelato_db.sql              # Database export (full)
├── composer.json                # PHP dependencies
├── composer.lock                # Dependencies lock file
├── index.php                    # Login page (entry point)
├── README.md                    # Dokumentasi ini
├── setup_database.sql           # Database schema setup
└── setup_updates.php            # Script update database
```

---

## 🗃 Database Schema

### Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ pesanan : processes
    pesanan ||--|{ detail_pesanan : contains
    menu ||--o{ detail_pesanan : ordered_in
    menu ||--o{ keranjang : added_to
    pesanan ||--o| pembayaran : has
    pesanan ||--o| ulasan : receives
    pelanggan_loyal }|--o{ pesanan : identifies

    users {
        int id_user PK
        varchar nama
        varchar email UK
        varchar password
        enum role "admin, kasir"
        timestamp created_at
    }

    menu {
        int id_menu PK
        varchar nama_menu
        enum kategori "Makanan, Minuman"
        decimal harga
        decimal harga_pokok
        int stok
        varchar foto_url
        enum status "Tersedia, Habis"
        timestamp created_at
    }

    pesanan {
        int id_pesanan PK
        int id_user FK
        varchar nama_pelanggan
        varchar nomor_telepon
        decimal total_harga
        decimal diskon
        decimal ppn
        decimal total_bayar
        enum jenis_pemesanan "Dine-in, Take Away, Catering"
        varchar nomor_meja
        enum status "Diproses, Selesai, Dibatalkan"
        timestamp created_at
    }

    detail_pesanan {
        int id_detail PK
        int id_pesanan FK
        int id_menu FK
        int jumlah
        decimal harga_satuan
    }

    pembayaran {
        int id_pembayaran PK
        int id_pesanan FK
        enum metode "Cash, Transfer Bank, QRIS, E-Wallet"
        decimal jumlah
        date tanggal
        timestamp created_at
    }

    ulasan {
        int id_ulasan PK
        int id_pesanan FK
        tinyint rating
        text komentar
        timestamp created_at
    }

    keranjang {
        int id_keranjang PK
        varchar session_id
        int id_user FK
        int id_menu FK
        int jumlah
        timestamp created_at
    }

    pelanggan_loyal {
        int id_pelanggan PK
        varchar nama
        varchar nomor_telepon
        int total_pembelian
        timestamp created_at
        timestamp updated_at
    }

    pengaturan {
        int id_pengaturan PK
        varchar kunci UK
        text nilai
        timestamp created_at
    }
```

### Tabel & Penjelasan

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Data pengguna admin dan kasir |
| `menu` | Data menu makanan dan minuman |
| `pesanan` | Data pesanan pelanggan |
| `detail_pesanan` | Detail item dalam pesanan |
| `pembayaran` | Rekaman transaksi pembayaran |
| `ulasan` | Rating dan komentar pelanggan |
| `keranjang` | Keranjang belanja sementara |
| `pelanggan_loyal` | Tracking loyalitas pelanggan |
| `pengaturan` | Konfigurasi sistem |

### Database Views

| View | Deskripsi |
|------|-----------|
| `menu_populer` | Menu dengan total penjualan terbanyak |
| `statistik_harian` | Statistik pesanan dan pendapatan per hari |

### Database Triggers

| Trigger | Tabel | Event | Deskripsi |
|---------|-------|-------|-----------|
| `kurangi_stok_after_detail_insert` | detail_pesanan | AFTER INSERT | Otomatis mengurangi stok menu |
| `kembalikan_stok_after_pesanan_update` | pesanan | AFTER UPDATE | Mengembalikan stok jika pesanan dibatalkan |

---

## 📖 Panduan Penggunaan

### Panel Admin

#### 1. Login
1. Buka `http://localhost/angelato/`
2. Masukkan email dan password
3. Klik tombol "Masuk"

#### 2. Dashboard
- Melihat statistik keseluruhan (pesanan, pendapatan, menu, ulasan)
- Monitoring 10 pesanan terbaru
- Navigasi ke berbagai fitur melalui sidebar

#### 3. Kelola Menu
1. Klik menu "Kelola Menu" pada sidebar
2. **Tambah Menu**: Klik tombol "Tambah Menu Baru"
   - Isi nama, kategori, harga jual, harga pokok, stok, dan URL foto
   - Klik "Tambah"
3. **Edit Menu**: Klik ikon edit (pensil biru) pada menu yang ingin diedit
4. **Hapus Menu**: Klik ikon hapus (tempat sampah merah) dan konfirmasi

#### 4. Kelola Pesanan
1. Klik menu "Kelola Pesanan" pada sidebar
2. Filter pesanan berdasarkan status atau tanggal
3. **Update Status**: Ubah dropdown status pada pesanan
   - `Diproses` → Pesanan sedang dikerjakan
   - `Selesai` → Pesanan telah selesai (stok akan berkurang)
   - `Dibatalkan` → Pesanan dibatalkan (stok dikembalikan)
4. **Lihat Detail**: Klik ikon mata untuk melihat detail pesanan

#### 5. Kelola Pembayaran
1. Klik menu "Pembayaran" pada sidebar
2. Lihat daftar seluruh transaksi pembayaran
3. Filter berdasarkan tanggal atau metode pembayaran

#### 6. Kelola Ulasan
1. Klik menu "Ulasan" pada sidebar
2. Lihat semua ulasan dari pelanggan
3. Statistik rating rata-rata tersedia

#### 7. Laporan
1. Klik menu "Laporan" pada sidebar
2. Pilih jenis laporan:
   - **Laporan Menu**: Penjualan dan profit per menu
   - **Laporan Pesanan**: Detail seluruh pesanan
   - **Laporan Pembayaran**: Rekap metode pembayaran
   - **Laporan Ulasan**: Analisis kepuasan pelanggan
3. Atur periode tanggal
4. Klik "Tampilkan" untuk melihat
5. Export ke PDF, Excel, atau cetak langsung

#### 8. Pengaturan
1. Klik menu "Pengaturan" pada sidebar
2. Ubah nama restoran sesuai kebutuhan
3. Konfigurasi token Fonnte untuk WhatsApp (opsional)

---

### Halaman Pelanggan

#### 1. Melihat Menu
1. Buka `http://localhost/angelato/customer/`
2. Browse katalog menu yang tersedia
3. Gunakan filter kategori (Makanan/Minuman)
4. Gunakan search untuk mencari menu spesifik

#### 2. Menambah ke Keranjang
1. Tentukan jumlah item yang diinginkan
2. Klik tombol "Tambah" pada menu

#### 3. Checkout
1. Klik tombol "Keranjang" pada navbar
2. Review item di keranjang
3. Ubah jumlah jika diperlukan atau hapus item
4. Isi form checkout:
   - Nama lengkap
   - Nomor telepon
   - Jenis pemesanan (Dine-in/Take Away/Catering)
   - Nomor meja (untuk Dine-in)
   - Metode pembayaran
5. Klik "Konfirmasi Pesanan"

#### 4. Melihat Riwayat Pesanan
1. Klik "Riwayat & Feedback" pada navbar
2. Masukkan nama dan nomor telepon
3. Klik "Cari Pesanan"
4. Lihat daftar pesanan sebelumnya

#### 5. Memberikan Ulasan
1. Pada halaman riwayat pesanan
2. Klik "Beri Ulasan" pada pesanan yang sudah selesai
3. Pilih rating (1-5 bintang)
4. Tulis komentar
5. Klik "Kirim Ulasan"

---

## 🔌 API & Integrasi

### WhatsApp Integration (Fonnte)

Aplikasi ini terintegrasi dengan Fonnte untuk mengirim notifikasi pesanan melalui WhatsApp.

#### Konfigurasi:
1. Daftar akun di [Fonnte](https://fonnte.com/)
2. Dapatkan API Token
3. Edit file `config/database.php`:
```php
function send_whatsapp($target, $message) {
    $token = "TOKEN_FONNTE_ANDA"; // Ganti dengan token Anda
    // ...
}
```

#### Format Pesan:
```
*STRUK PESANAN ANGELATO*

No. Pesanan: #123
Nama: John Doe
Tanggal: 19/01/2026 12:30

--------------------------------
Nasi Goreng Special x2 = Rp 50.000
Es Teh Manis x2 = Rp 10.000
--------------------------------
Subtotal: Rp 60.000
PPN (10%): Rp 6.000
*Total Bayar: Rp 66.000*

Terima kasih telah memesan!
```

---

## 📸 Screenshot

### Halaman Login
Halaman login admin/kasir dengan desain modern dan validasi form.

### Dashboard Admin
Dashboard dengan statistik real-time dan monitoring pesanan terbaru.

### Halaman Menu Pelanggan
Katalog menu dengan tampilan card yang menarik dan responsif.

### Halaman Keranjang
Shopping cart dengan kalkulasi otomatis dan form checkout.

### Halaman Laporan
Laporan komprehensif dengan opsi export PDF dan Excel.

---

## 🤝 Kontribusi

Kami sangat menghargai kontribusi dari komunitas! Berikut cara untuk berkontribusi:

1. **Fork** repository ini
2. **Clone** fork Anda:
   ```bash
   git clone https://github.com/username-anda/angelato.git
   ```
3. Buat **branch** baru:
   ```bash
   git checkout -b fitur-baru
   ```
4. Lakukan perubahan dan **commit**:
   ```bash
   git commit -m "Menambahkan fitur X"
   ```
5. **Push** ke branch:
   ```bash
   git push origin fitur-baru
   ```
6. Buat **Pull Request**

### Guidelines
- Ikuti coding style yang sudah ada
- Tambahkan komentar untuk kode yang kompleks
- Test perubahan sebelum submit PR
- Update dokumentasi jika diperlukan

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).



---

## 👨‍💻 Developer

<p align="center">
  <a href="https://github.com/4lifbima">
    <img src="https://avatars.githubusercontent.com/u/152723454?v=4" alt="Developer Avatar" width="150" height="150" style="border-radius: 50%;">
  </a>
</p>

<h3 align="center">
  <a href="https://github.com/4lifbima">@4lifbima</a>
</h3>

<p align="center">
  <strong>Full Stack Developer</strong>
</p>

<p align="center">
  <a href="https://github.com/4lifbima">
    <img src="https://img.shields.io/badge/GitHub-100000?style=for-the-badge&logo=github&logoColor=white" alt="GitHub">
  </a>
</p>

<p align="center">
  <img src="https://github-readme-stats.vercel.app/api?username=4lifbima&show_icons=true&theme=radical" alt="GitHub Stats">
</p>

---

<p align="center">
  <strong>🍽️ ANGELATO - Sistem E-Bisnis Rumah Makan</strong><br>
  <em>Dibuat dengan ❤️ untuk memudahkan operasional bisnis kuliner Anda</em>
</p>

<p align="center">
  <sub>© 2026 Angelato. All rights reserved.</sub>
</p>
