# FINORA — Docker & GitHub CI

Dokumen ini adalah tambahan untuk README utama FINORA. Docker merupakan opsi terpisah; FINORA tetap dapat dijalankan secara lokal menggunakan XAMPP/MySQL.

## Isolasi dari EKSPLORE

Konfigurasi ini khusus FINORA:
- Compose project: `finora`
- App container: `finora-app`
- Database container: `finora-db`
- Network: `finora-network`
- Database volume: `finora-db-data`
- Upload volume: `finora-storage`
- App URL: `http://localhost:8085`
- MySQL host port: `3307` (hanya bind ke localhost)

Jangan mengganti nama resource ini menjadi nama milik proyek lain. Jangan jalankan perintah Docker dari folder EKSPLORE.

## Persiapan

Pastikan Docker Desktop dan Docker Compose tersedia. Dari PowerShell, masuk ke folder FINORA:

```powershell
cd D:\PROJECT\FINORA
Copy-Item .env.docker.example .env.docker
```

`.env.docker` sudah diabaikan oleh Git (lihat `.gitignore`). Jangan commit file tersebut.

Edit `.env.docker`, lalu isi:

| Variabel | Keterangan |
|---|---|
| `APP_KEY` | Kunci Laravel, format `base64:...` |
| `APP_URL` | URL aplikasi, default `http://localhost:8085` |
| `FINORA_APP_PORT` | Port host aplikasi, default `8085` |
| `FINORA_DB_PORT` | Port host MySQL, default `3307` |
| `FINORA_DB_DATABASE` | Nama database, default `finora` |
| `FINORA_DB_USERNAME` | User database, default `finora` |
| `FINORA_DB_PASSWORD` | Password user database (wajib diisi) |
| `FINORA_DB_ROOT_PASSWORD` | Password root MySQL (wajib diisi) |

Buat `APP_KEY` menggunakan instalasi Laravel lokal:

```powershell
php artisan key:generate --show
```

Salin hasil `base64:...` ke `APP_KEY`. Gunakan password unik dan kuat; jangan gunakan nilai contoh.

> `docker-compose.yml` memakai `DB_HOST=db`, `DB_PORT=3306`, `APP_ENV=production`, dan `APP_DEBUG=false`. Password tidak ditulis langsung di file Compose, semuanya dibaca dari `.env.docker`.

## Validasi dan menjalankan

```powershell
docker compose --env-file .env.docker config --quiet
docker compose --env-file .env.docker up -d --build
```

Tunggu kesehatan container:

```powershell
docker compose --env-file .env.docker ps
```

Container `finora-app` memiliki healthcheck ke `http://127.0.0.1:8000/health/ready` (memeriksa APP_KEY, koneksi database, dan tabel session), dan `finora-db` memiliki healthcheck `mysqladmin ping`. Aplikasi baru start setelah database sehat.

Jalankan migrasi pertama kali secara eksplisit (aman, tidak menghapus data). Migrasi juga dijalankan otomatis saat container start melalui `docker/entrypoint.sh`:

```powershell
docker compose --env-file .env.docker exec app php artisan migrate --force
```

Buka `http://localhost:8085`.

> Catatan: Docker memakai database FINORA terpisah dalam volume `finora-db-data`. Database XAMPP lokal tidak otomatis disalin atau diubah. Upload gambar target disimpan di volume `finora-storage` sehingga tetap ada saat container di-rebuild.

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

Kredensial MySQL pada workflow hanya untuk database pengujian sementara di runner GitHub dan tidak dipakai oleh aplikasi production. Tests Laravel tetap memakai SQLite in-memory sesuai `phpunit.xml`, sehingga tidak menyentuh database MySQL pengguna.

Jika workflow gagal karena dependensi atau konfigurasi proyek, periksa log GitHub Actions dan sesuaikan workflow dengan kebutuhan aplikasi yang sebenarnya.

## Deploy Railway (production)

### Variabel wajib

| Variabel | Nilai yang benar |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | key valid 32 byte, format `base64:...` |
| `APP_URL` | domain Railway, mis. `https://finora-production-356e570a.up.railway.app` |
| `DB_CONNECTION` | `mysql` (sesuai database Railway) |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | kredensial database Railway |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |

`APP_KEY` **wajib**. Entrypoint memvalidasi key sebelum aplikasi dijalankan:

- Jika `APP_KEY` kosong atau panjangnya bukan 32 byte, container berhenti dan menulis pesan `FATAL: APP_KEY ...` ke log Railway. Aplikasi tidak akan menyajikan HTTP 500 yang membingungkan.
- Spasi, newline, atau tanda kutip yang ikut tersalin akan dinormalisasi otomatis tanpa mengubah nilai key.
- Jangan pernah menaruh `APP_KEY` di repository, Dockerfile, atau laporan.

Generate key baru bila belum punya (jalankan lokal, jangan bagikan hasilnya):

```powershell
php artisan key:generate --show
```

Bila database production sudah berisi session terenkripsi dengan key lama, gunakan key lama tersebut. Mengganti key hanya membatalkan session/login, tidak menghapus data tabungan atau transaksi.

### Migrasi otomatis dan logging

- `docker/entrypoint.sh` menjalankan `php artisan migrate --force --no-interaction` saat start (idempotent, tidak menghapus data). Ini memastikan tabel `users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, dan tabel FINORA tersedia pada database Railway yang baru. Set `RUN_MIGRATIONS=false` untuk menonaktifkan.
- `LOG_CHANNEL` default di container adalah `stderr`, sehingga exception production terlihat di Railway logs. Nilai `LOG_CHANNEL` eksplisit dari Railway tetap diutamakan.
- `APP_DEBUG=true` akan memunculkan peringatan di log. Gunakan `false` di production.

### Health check

- `GET /up` — liveness sederhana (tanpa session/database).
- `GET /health/ready` — readiness; mengembalikan `200` dengan `{"status":"ok","checks":{...}}` hanya jika APP_KEY valid, database terhubung, dan tabel session ada. Jika tidak, `503` dengan `"status":"degraded"`. Endpoint ini tidak memakai middleware web sehingga tetap bisa diakses saat session bermasalah.

Healthcheck Docker memakai `/health/ready`. Di Railway, gunakan endpoint yang sama bila healthcheck dikonfigurasi manual.

### Verifikasi setelah deploy

```powershell
$base = 'https://finora-production-356e570a.up.railway.app'
curl.exe -s "$base/health/ready"
curl.exe -s -o NUL -w "login:%{http_code}`n" "$base/login"
curl.exe -s -o NUL -w "register:%{http_code}`n" "$base/register"
curl.exe -s -o NUL -w "home:%{http_code}`n" "$base/"
```

Hasil yang benar: `/health/ready` → `200` dan `"status":"ok"`; `/login`, `/register`, dan `/` → `200`.

Jangan menjalankan `migrate:fresh`, `db:wipe`, atau perintah yang menghapus database/data pengguna.
