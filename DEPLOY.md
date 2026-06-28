# Deploy ReKain ke Railway

Panduan ini mengasumsikan Anda sudah punya akun [GitHub](https://github.com) dan [Railway](https://railway.app) (bisa login pakai akun GitHub).

## 1. Push kode ke GitHub

Dari folder project (`ReKain/`), di terminal:

```bash
git init
git add .
git commit -m "Initial commit - ReKain"
```

Buat repo baru di GitHub (lewat web, jangan centang "Initialize with README" karena sudah ada), lalu:

```bash
git remote add origin https://github.com/USERNAME/ReKain.git
git branch -M main
git push -u origin main
```

> File `.env` **tidak akan ikut ter-push** (sudah ada di `.gitignore`) — itu memang benar, kredensial production nanti diisi langsung di dashboard Railway, bukan di repo.

## 2. Buat Project di Railway

1. Di [railway.app](https://railway.app), klik **New Project** → **Deploy from GitHub repo** → pilih repo `ReKain` yang baru di-push.
2. Railway akan otomatis mendeteksi `Dockerfile` di root project ini dan memakainya untuk build (sudah saya siapkan, mencakup PHP 8.1 + ekstensi yang dibutuhkan Laravel + Apache).
3. Tambah database: di project yang sama, klik **+ New** → **Database** → **Add MySQL**. Railway otomatis membuatkan instance MySQL terpisah dengan variabel `MYSQLHOST`, `MYSQLPORT`, `MYSQLUSER`, `MYSQLPASSWORD`, `MYSQLDATABASE`.

## 3. Generate APP_KEY (lakukan di lokal, bukan di Railway)

```bash
php artisan key:generate --show
```

Salin nilai `base64:...` yang muncul — ini dipakai di langkah berikutnya.

## 4. Set Environment Variables

Klik service web (bukan service MySQL) → tab **Variables** → tambahkan:

| Key | Value |
|---|---|
| `APP_NAME` | `ReKain` |
| `APP_ENV` | `production` |
| `APP_KEY` | `base64:...` (hasil langkah 3) |
| `APP_DEBUG` | `false` |
| `APP_URL` | isi setelah dapat domain di langkah 5, mis. `https://rekain-production.up.railway.app` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `${{MySQL.MYSQLHOST}}` |
| `DB_PORT` | `${{MySQL.MYSQLPORT}}` |
| `DB_DATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `DB_USERNAME` | `${{MySQL.MYSQLUSER}}` |
| `DB_PASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |
| `SESSION_DRIVER` | `file` |
| `FILESYSTEM_DISK` | `public` |
| `LOG_CHANNEL` | `stack` |

> Notasi `${{MySQL.MYSQLHOST}}` itu fitur Railway untuk mereferensikan variabel dari service lain di project yang sama — tinggal ketik persis seperti itu (sesuaikan nama service kalau Anda menamai MySQL-nya beda).

## 5. Generate Domain & Deploy

1. Tab **Settings** pada service web → bagian **Networking** → klik **Generate Domain**. Railway akan kasih URL publik (`https://....up.railway.app`).
2. Tempel URL itu ke variable `APP_URL` (langkah 4), lalu **Redeploy**.
3. Railway otomatis build image dari `Dockerfile`, dan setiap kali container start, `docker/entrypoint.sh` otomatis menjalankan `php artisan migrate --force` — jadi tabel akan terbentuk otomatis di deploy pertama.

## 6. (Opsional) Isi Data Contoh

Migration otomatis jalan, tapi **seeder tidak** (sengaja, supaya redeploy tidak menimpa data asli berulang kali). Untuk isi data contoh sekali saja, pakai [Railway CLI](https://docs.railway.app/guides/cli):

```bash
railway login
railway link            # pilih project ReKain Anda
railway run php artisan db:seed
```

## 7. PENTING — Upload Foto akan Hilang Tiap Redeploy

Railway, secara default, punya **filesystem ephemeral** — artinya foto yang diunggah lewat fitur upload kain/logo/impact story (disimpan di `storage/app/public`) akan **hilang setiap kali Anda redeploy**. Dua pilihan:

- **Cepat tapi sementara**: tambahkan **Volume** di Railway (tab **Settings** service web → **Volumes** → mount ke path `/var/www/html/storage/app/public`). Ini membuat foto persisten selama Anda tidak pindah/hapus volume — cukup untuk demo/MVP.
- **Proper untuk produksi**: pakai storage S3-compatible (mis. Cloudflare R2, AWS S3, atau Railway juga ada plugin object storage) dan ganti `FILESYSTEM_DISK=s3` + isi kredensial S3 di env — Laravel sudah siap pakai driver `s3` bawaan, tinggal `composer require league/flysystem-aws-s3-v3` lalu set variabel `AWS_*` di `.env`/Railway.

## Ringkasan File yang Sudah Disiapkan

| File | Fungsi |
|---|---|
| `Dockerfile` | Image PHP 8.1 + Apache + ekstensi MySQL, siap dipakai Railway |
| `docker/entrypoint.sh` | Jalan otomatis tiap container start: set port, migrate, cache config |
| `docker/apache-port.sh` | Menyesuaikan port Apache dengan `$PORT` dinamis dari Railway |
| `railway.json` | Memberitahu Railway eksplisit untuk pakai `Dockerfile` (bukan auto-detect Nixpacks) |
| `.dockerignore` | Supaya `vendor/`, `.git/`, dll tidak ikut masuk image (build lebih cepat & ringan) |
