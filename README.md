# FINORA 💰

**Smart Personal Savings Management Application**

FINORA adalah aplikasi pengelolaan tabungan pribadi berbasis web yang dirancang untuk membantu pengguna mengatur target tabungan, mencatat uang masuk dan keluar, serta memantau perkembangan keuangan dengan mudah.

## ✨ Fitur Utama

- **Dashboard** — Ringkasan saldo, pemasukan, pengeluaran, dan target tabungan.
- **Target Tabungan** — Membuat dan mengelola beberapa target tabungan.
- **Setoran** — Mencatat uang yang dimasukkan ke tabungan.
- **Penarikan** — Mencatat uang yang dikeluarkan beserta kategori dan alasannya.
- **Riwayat Transaksi** — Melihat seluruh aktivitas keuangan.
- **Laporan Keuangan** — Memantau perkembangan tabungan dan transaksi.
- **Manajemen Profil** — Mengelola informasi akun pengguna.
- **Responsive UI** — Dirancang untuk desktop, tablet, dan perangkat mobile.

## 🛠️ Teknologi

| Teknologi | Kegunaan |
|---|---|
| Laravel 12 | Backend framework |
| PHP 8.5 | Backend programming language |
| MySQL | Database |
| Blade | Template engine |
| Tailwind CSS | Styling |
| Alpine.js | Interaksi UI |
| Vite | Frontend build tool |
| Laravel Breeze | Authentication |

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/tediaditya508-jpg/FINORA.git
```

### 2. Masuk ke Folder

```bash
cd FINORA
```

### 3. Install Dependencies

```bash
composer install
npm install
```

### 4. Konfigurasi Environment

```bash
cp .env.example .env
```

Atur konfigurasi database MySQL di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=finora
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Jalankan Migration

Pastikan database `finora` sudah dibuat terlebih dahulu.

```bash
php artisan migrate
```

### 7. Build Frontend

```bash
npm run build
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui:

http://127.0.0.1:8000

## 📁 Project Structure

```text
FINORA/
├── app/
│   ├── Http/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── public/
├── tests/
├── .env.example
└── README.md
```

## 🔐 Security

- Authentication untuk pengguna.
- Validasi data pada backend.
- Pembatasan akses berdasarkan pemilik data.
- Pengamanan transaksi keuangan.
- File environment dan kredensial tidak boleh dipublikasikan.

## 📌 Project Status

**Development — In Progress**

FINORA terus dikembangkan untuk menjadi aplikasi pengelolaan tabungan pribadi yang modern, aman, dan mudah digunakan.

## 👨‍💻 Developer

**Tedi Aditya**

GitHub: [@tediaditya508-jpg](https://github.com/tediaditya508-jpg)

---

© 2026 FINORA. All Rights Reserved.