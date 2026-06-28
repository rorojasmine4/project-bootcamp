# ReKain — Dari Sisa Menjadi Karya

Platform yang menghubungkan **konveksi** (pemilik sisa kain layak guna) dengan **UMKM** (pelaku usaha yang membutuhkan bahan baku), untuk mendukung ekonomi sirkular tekstil di Indonesia.

**Status: lengkap & siap pakai.** Semua fitur sudah tersambung end-to-end — autentikasi sungguhan, ketiga dashboard (Admin, Konveksi, UMKM) beserta seluruh sub-halaman, dan seluruh aksi (CRUD kain, ajukan & setujui/tolak pengajuan, penyaluran otomatis, leaderboard, impact stories, verifikasi akun, laporan) — sudah ditest end-to-end terhadap **MySQL** sungguhan, bukan sekadar tampilan.

## Tumpukan Teknologi

- **Laravel 10**, PHP **8.1**
- **MVC Architecture**, **Laravel Eloquent ORM**
- **Laravel Authentication** (session-based, role-aware — bukan Breeze/Fortify, ditulis manual di `AuthController`)
- **Blade Template Engine**
- **Bootstrap 5** + **Bootstrap Icons** (lewat CDN, tanpa perlu `npm run build`)
- Layout **responsif** (mobile & desktop) + **Dark Mode** (toggle bulan/matahari di setiap halaman, tersimpan di `localStorage`)
- **Database MySQL**

## Jalankan di Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL kosong bernama `rekain` (atau sesuaikan nama di `.env`), lalu:

```bash
# Sesuaikan kredensial MySQL Anda di .env terlebih dahulu:
# DB_DATABASE=rekain
# DB_USERNAME=root
# DB_PASSWORD=

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://localhost:8000`.

> Alternatif: import langsung `rekain.sql` (sudah berisi skema + data contoh, hasil `mysqldump` dari migration+seeder yang sama) lewat phpMyAdmin/Adminer/CLI jika Anda tidak ingin menjalankan `migrate`.

### Akun Contoh (password semua: `password`)

| Peran | Email |
|---|---|
| Admin | `admin@rekain.id` |
| Konveksi (PT Maju Textile) | `konveksi1@rekain.id` |
| Konveksi (CV Nusantara Garment) | `konveksi2@rekain.id` |
| UMKM (UMKM Kreativa) | `umkm1@rekain.id` |

Atau klik **Daftar** di landing page untuk membuat akun Konveksi/UMKM baru — pendaftaran otomatis membuat baris `users` + `konveksi`/`umkm` sekaligus dan langsung login.

## Fitur per Peran

**Konveksi** — dashboard ringkasan dampak & sustainability score; unggah/edit/hapus sisa kain ke katalog; tinjau & setujui/tolak pengajuan dari UMKM (approve otomatis membuat catatan penyaluran); riwayat penyaluran; leaderboard kontributor; lihat impact stories dari UMKM mitra; kelola profil perusahaan.

**UMKM** — jelajahi & filter katalog kain dari semua konveksi terverifikasi; ajukan permintaan kain langsung dari katalog (modal Bootstrap); pantau status pengajuan sendiri; lihat daftar mitra konveksi; bagikan & kelola impact stories (foto + cerita, menunggu kurasi admin); kelola profil UMKM.

**Admin** — ringkasan KPI ekosistem (dihitung langsung dari data, bukan angka dummy) + 3 grafik Chart.js (distribusi bulanan, kontribusi per konveksi, pertumbuhan UMKM) yang diagregasi nyata dari tabel `penyaluran`/`umkm`; verifikasi/tolak pendaftaran konveksi & UMKM baru (dengan filter status); pantau seluruh riwayat penyaluran; kurasi (tayangkan/tolak) impact stories sebelum tampil di landing page; laporan agregat dengan tren bulanan & top kontributor; pengaturan akun sendiri.

Semua route dibatasi middleware `auth` + `role:...` (lihat `app/Http/Middleware/EnsureUserHasRole.php`) — pengguna satu peran tidak bisa membuka dashboard peran lain (akan mendapat 403).

## Notifikasi & Badge Otomatis (baru)

- **Notifikasi real-time** (lonceng di topbar tiap dashboard, badge merah jumlah belum dibaca, dropdown 5 terbaru + halaman `/notifikasi` lengkap) otomatis terkirim saat: UMKM mengajukan kain baru → konveksi pemilik; konveksi menyetujui/menolak pengajuan → UMKM pengaju; admin memverifikasi/menolak akun konveksi/UMKM → pemilik akun; admin menayangkan/menolak impact story → UMKM pengirim; konveksi meraih badge baru → konveksi tersebut. Lihat `app/Services/NotificationService.php`.
- **Badge otomatis** (`app/Services/BadgeService.php`) — setiap kali pengajuan disetujui, `impact_score` konveksi bertambah otomatis (10 poin/Kg tersalurkan), lalu sistem mengecek apakah konveksi sudah memenuhi syarat badge baru (tabel `badges`, kolom `syarat_minimal_impact_score`) dan memberikannya otomatis tanpa campur tangan admin.

## Validasi Bisnis Tambahan (baru)

- Konveksi yang **belum diverifikasi admin** tidak bisa mengunggah kain ke katalog (pesan error jelas ditampilkan di form).
- UMKM hanya bisa mengajukan kain dari konveksi yang **sudah terverifikasi**.
- Pengajuan UMKM divalidasi terhadap stok asli kain (transaksi DB + `lockForUpdate()` mencegah dua UMKM mengajukan kain yang sama secara bersamaan / over-allocation).
- Saat konveksi menyetujui pengajuan, stok kain berkurang sesuai jumlah yang disetujui (bukan langsung habis) — jika masih ada sisa, kain tetap "tersedia" untuk pengajuan berikutnya.
- Pengajuan yang ditolak konveksi otomatis mengembalikan status kain ke "tersedia".

## Konsep Desain

Identitas visual dibangun dari materi nyata platform ini: **sisa kain**. Token warna & font kustom (Forest Green, Terracotta, font Fraunces/Plus Jakarta Sans/IBM Plex Mono) didefinisikan di `public/css/app.css` sebagai CSS variables, lalu dipadukan dengan komponen & grid Bootstrap 5 (`navbar`, `card`, `modal`, `table`, `form-control`, dst) sehingga tetap terasa branded namun memakai struktur Bootstrap standar — termasuk override penuh untuk `[data-bs-theme="dark"]`.

| Token | Nilai |
|---|---|
| Primary — Forest Green | `#2E7D32` |
| Secondary — Sage Green | `#A5D6A7` |
| Accent — Terracotta | `#D97757` |
| Font judul | Fraunces |
| Font isi | Plus Jakarta Sans |
| Font data/angka | IBM Plex Mono |

## Struktur Penting

```
app/Http/Controllers/
  AuthController.php          # login, register, logout (session-based)
  LandingController.php       # halaman publik
  Konveksi/*Controller.php    # Dashboard, Kain, Pengajuan, Penyaluran, Leaderboard, Story, Profil
  Umkm/*Controller.php        # Dashboard, Katalog, Pengajuan, Mitra, Story, Profil
  Admin/*Controller.php       # Dashboard, Konveksi, Umkm, Penyaluran, Story, Laporan, Pengaturan
app/Http/Middleware/EnsureUserHasRole.php
app/Models/                   # User, Role, Konveksi, Umkm, Kain, KategoriKain, Pengajuan,
                               # Penyaluran, ImpactStory, Badge, dst — relasi Eloquent lengkap
resources/views/
  layouts/app.blade.php       # shell Bootstrap 5 + dark mode toggle (dipakai semua halaman)
  layouts/site.blade.php      # navbar + footer publik
  layouts/dashboard.blade.php # sidebar + topbar untuk 3 dashboard
  partials/sidebar-*.blade.php
database/migrations/          # 14 tabel khusus ReKain + tabel bawaan Laravel
database/seeders/DatabaseSeeder.php
rekain.sql                    # dump siap import (skema + data contoh)
```

## Catatan Pengembangan Lanjutan

Yang masih **belum** ada (di luar lingkup permintaan saat ini, tapi jujur perlu disebut):

- Password reset & email verification belum diimplementasi — bisa ditambah lewat `Illuminate\Auth\Notifications` bawaan Laravel.
- Rate limiting/throttle khusus di endpoint login belum diaktifkan (default Laravel `throttle` belum dipasang di route login).
- Riwayat perubahan status mendetail (log siapa-kapan untuk tiap transisi pengajuan/penyaluran) belum berupa tabel audit terpisah — saat ini hanya status akhir + timestamp `created_at`/`updated_at`. Notifikasi sudah mencatat momen pentingnya, tapi belum ada halaman "timeline lengkap" per pengajuan.
- Export laporan ke PDF/Excel — halaman laporan baru bisa dilihat di browser, belum bisa diunduh.
- Testing otomatis (`tests/Feature`) masih kosong — seluruh skenario di atas saya test manual lewat curl terhadap MySQL sungguhan, bukan suite PHPUnit/Pest yang bisa dijalankan ulang otomatis.
- Upload foto (kain, logo, impact story) memakai `storage/app/public` lewat `php artisan storage:link` — pastikan symlink ini ada di server produksi, atau ganti ke disk S3-compatible untuk hosting tanpa symlink.
