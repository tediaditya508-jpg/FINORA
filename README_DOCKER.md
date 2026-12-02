# FINORA — Docker & GitHub CI

Dokumen ini adalah tambahan untuk README utama FINORA. Docker merupakan opsi terpisah; FINORA tetap dapat dijalankan secara lokal menggunakan XAMPP.

## Isolasi dari EKSPLORE

Konfigurasi ini khusus FINORA:
- Compose project: `finora`
- App container: `finora-app`
- Database container: `finora-db`
- Network: `finora-network`
- Database volume: `finora-db-data`
- App URL: `http://localhost:8085`
- MySQL host port: `3307` (hanya bind ke localhost)

Jangan mengganti nama resource ini menjadi nama milik proyek lain. Jangan jalankan perintah Docker dari folder EKSPLORE.

## Persiapan

Pastikan Docker Desktop dan Docker Compose tersedia. Dari PowerShell, masuk ke folder FINORA:

```powershell
cd D:\\PROJECT\\FINORA
Copy-Item .env.docker.example .env.docker
```

Pastikan `.env.docker` juga diabaikan oleh Git. Tambahkan baris berikut ke `.gitignore` yang sudah ada (jangan mengganti seluruh file):

```gitignore
.env.docker
```

Edit `.env.docker`. Buat APP_KEY menggunakan instalasi Laravel lokal:

```powershell
php artisan key:generate --show
```

Salin hasil `base64:...` ke `APP_KEY` dalam `.env.docker`. Ganti kedua password contoh dengan password unik yang kuat. Jangan commit `.env.docker`.

## Validasi dan menjalankan

```powershell
docker compose --env-file .env.docker config --quiet
docker compose --env-file .env.docker up -d --build
```

Setelah container berjalan, jalankan migrasi pertama kali secara eksplisit:

```powershell
docker compose --env-file .env.docker exec app php artisan migrate --force
```

Buka `http://localhost:8085`.

> Catatan: Docker memakai database FINORA terpisah dalam volume `finora-db-data`. Database XAMPP lokal tidak otomatis disalin atau diubah.

## Perintah yang aman untuk FINORA

Lihat status:

```powershell
docker compose --env-file .env.docker ps
```

Lihat log aplikasi:

```powershell
docker compose --env-file .env.docker logs -f app
```

Hentikan container FINORA tanpa menghapus database:

```powershell
docker compose --env-file .env.docker stop
```

Jalankan kembali:

```powershell
docker compose --env-file .env.docker start
```

Jangan gunakan `docker compose down -v`, `docker volume prune`, `docker system prune`, atau perintah penghapusan resource global. Jangan hapus volume database jika ingin mempertahankan data.

## GitHub Actions

Workflow `.github/workflows/ci.yml` menjalankan validasi Composer, migrasi database pengujian, Laravel tests, dan build frontend ketika ada push atau pull request ke `main`.

Jika workflow gagal karena dependensi atau konfigurasi proyek, periksa log GitHub Actions dan sesuaikan workflow dengan kebutuhan aplikasi yang sebenarnya.
