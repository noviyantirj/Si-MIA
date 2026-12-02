# Si MIA — Sistem Manajemen Inventaris Alat

**Kelompok 3 · Laboratorium / RT-RW**

> **Judul Proyek:** Otomatisasi Deployment Sistem Manajemen Inventaris Alat Menggunakan CapRover
> **Konteks sehari-hari:** pengelolaan peminjaman alat lab sekolah **atau** inventaris fasilitas RT/RW yang masih dicatat manual di **buku besar**.
> **Tech Stack:** **CapRover + PHP (Laravel) + MariaDB**

Landing page + aplikasi **CRUD inventaris & peminjaman** dengan desain **Neo-brutalism Si MIA**
(palet `#E89EB8` / `#171e19` / `#b7c6c2` / `#000000` / `#ffffff`, Cabinet Grotesk + Satoshi,
border 2px hitam, hard shadow 4/8px tanpa blur, press effect, dot pattern, Lucide via Iconify, Tailwind CDN).
Desain acuan: `reference/simia-landing.reference.html` (landing statis asli).

---

## Cakupan fitur

**Inventaris (CRUD `tools`)**
- `GET /tools` — daftar + pencarian (nama/kode/kategori/lokasi), paginasi
- `GET /tools/create`, `POST /tools` — tambah alat
- `GET /tools/{tool}`, `PUT/PATCH /tools/{tool}`, `DELETE /tools/{tool}` — detail/edit/hapus
- Field: `name`, `code` (unik), `category`, `condition` (baik/rusak/perbaikan), `location`, `quantity`, `quantity_available`, `description`

**Peminjaman (`borrowings`)**
- `GET /borrowings` (filter status), `GET /borrowings/create`, `POST /borrowings` — ajukan (status `diajukan`)
- `PATCH /borrowings/{borrowing}/approve` — setujui + tandai `dipinjam` + kurangi stok (transaksi `lockForUpdate`)
- `PATCH /borrowings/{borrowing}/reject` — tolak (`ditolak`)
- `PATCH /borrowings/{borrowing}/return` — kembalikan (`dikembalikan`) + kembalikan stok (transaksi)
- `DELETE /borrowings/{borrowing}`
- Status: `diajukan → disetujui/dipinjam → dikembalikan`, `ditolak`; deteksi **jatuh tempo**

**Dashboard** `GET /dashboard` — total alat/unit, tersedia, dipinjam, jatuh tempo, peminjaman aktif & riwayat.
**Landing** `GET /` — hero/tech-stack/fitur/CTA Neo-brutalism Si MIA.

**Autentikasi & role**
- `GET /login`, `POST /login` (throttle 6/menit), `POST /logout` — session auth + remember me.
- Semua route aplikasi (`/dashboard`, `/tools`, `/borrowings`) wajib login.
- `admin`: kelola alat + setujui/tolak/kembalikan/hapus peminjaman.
- `peminjam`: lihat inventaris & ajukan peminjaman.
- Registrasi publik dibuka untuk peminjam; akun admin hanya dibuat lewat `AdminUserSeeder` dengan `ADMIN_*` di `.env`.

---

## Tech Stack
- **Framework:** Laravel 13 (PHP 8.3+)
- **Database:** MariaDB 11 (MySQL-compatible, `pdo_mysql`/`mysqli`, `utf8mb4`); SQLite hanya untuk uji lokal
- **Deployment:** CapRover (Docker) — `Dockerfile`, `captain-definition`, `docker-compose.yml`
- **Frontend:** Blade + Tailwind CDN + Lucide/Iconify + Fontshare (Cabinet Grotesk, Satoshi)

---

## Menjalankan lokal

Prasyarat: PHP 8.3+, Composer, **MariaDB** (atau pakai SQLite untuk uji).

```bash
cp .env.example .env
php artisan key:generate

# MariaDB (default). Sesuaikan DB_* di .env.
#   DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3306
#   DB_DATABASE=simia_inventaris DB_USERNAME=simia DB_PASSWORD=...

php artisan migrate --seed
php artisan serve          # http://127.0.0.1:8000
```

Seeder admin hanya berjalan jika `ADMIN_EMAIL` dan `ADMIN_PASSWORD` diisi di `.env`; tidak ada kredensial default. Isi `ADMIN_USERNAME` juga jika ingin login dengan username. Seeder juga mengisi contoh alat lab & fasilitas RT/RW. Peminjam dapat mendaftar sendiri lewat `/register`; akun admin dikelola lewat environment. Jika database sudah pernah di-seed sebelum auth dipasang, jalankan `php artisan db:seed` sekali agar role admin diperbarui.

### Lokal dengan Docker + MariaDB
```bash
cp .env.example .env && php artisan key:generate
docker compose up -d      # app :8080 + MariaDB :3306
```

### Uji
```bash
php artisan test
php artisan migrate:fresh --seed
```

### Migrasi dari versi NeoBolt

Rename ini juga mengganti identifier teknis, bukan cuma tampilan. Kalau sudah ada data lama:

1. Backup DB lama: `mysqldump -u neobolt -p neobolt_inventaris > neobolt.sql`.
2. Buat database + user baru `simia_inventaris` / `simia`, lalu restore dump tersebut.
3. Update `.env`: `APP_NAME="Si MIA"`, `DB_DATABASE=simia_inventaris`, `DB_USERNAME=simia`.
4. Docker Compose: volume lama (`neobolt-inventaris_neobolt_*`) tidak otomatis dipakai oleh `simia-inventaris_simia_*`. Salin datanya, atau tetap pakai volume lama lewat override compose. Database di dalam volume lama juga masih bernama `neobolt_inventaris`; rename lewat dump/restore (paling aman) atau `RENAME TABLE` per tabel.

Repo GitHub juga perlu di-rename oleh **owner** menjadi `Si-MIA` (Settings → Repository name). GitHub otomatis me-redirect URL lama.

---

## Deploy ke CapRover

1. Buat aplikasi CapRover + **One-Click/MariaDB** (atau app MariaDB terpisah); catat host/db/user/password.
2. Push repo ini ke GitHub, lalu **Deploy from GitHub** di CapRover (repo `noviyantirj/Si-MIA`).
3. `captain-definition` sudah menunjuk `Dockerfile`.
4. Set **environment variables** di CapRover (JANGAN commit `.env`):
   - `APP_KEY` (hasil `php artisan key:generate --show`)
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://app.domainmu`
   - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT=3306`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `ADMIN_EMAIL`, `ADMIN_USERNAME`, `ADMIN_PASSWORD` (akun admin; jangan di-commit)
5. Container otomatis `php artisan config:cache` + `php artisan migrate --force` + Apache. Port HTTP 80.
6. (Opsional) Isi `ADMIN_EMAIL`, `ADMIN_USERNAME`, `ADMIN_PASSWORD` di environment CapRover, lalu `php artisan db:seed` sekali untuk data awal. Tidak ada kredensial admin default.

> **MariaDB:** `utf8mb4` / `utf8mb4_unicode_ci`. Sediakan database & user dengan hak penuh pada `DB_DATABASE`.

---

## Keamanan & catatan kejujuran

- `.env` **tidak** di-commit; `.gitignore` Laravel mengabaikannya. Gunakan `.env.example` + env CapRover.
- **JANGAN** commit Personal Access Token / password. Token GitHub hanya dipakai runtime untuk push, tidak disimpan di repo/log.
- **Autentikasi sudah dipasang** (session-based, tanpa package tambahan). Route aplikasi dilindungi middleware `auth`; aksi pengelolaan memakai `role:admin`. Registrasi publik dibuka untuk peminjam. Gunakan password admin yang kuat dan HTTPS di produksi; jangan gunakan kredensial default.
- Transaksi stok memakai `DB::transaction` + `lockForUpdate`. CRUD divalidasi.
- Konten `data-icon`, `lucide`, Fontshare, Tailwind CDN butuh koneksi internet di browser.

---

## Struktur tambahan

```
app/Http/Controllers/   HomeController, DashboardController, ToolController, BorrowingController
app/Http/Middleware/    EnsureRole.php
app/Models/             Tool.php, Borrowing.php, User.php
database/migrations/    +add_role_to_users, +create_tools, +create_borrowings
database/seeders/       DatabaseSeeder.php
resources/views/        layouts/app, home, dashboard, tools/*, borrowings/*
Dockerfile  captain-definition  docker-compose.yml  .env.example
reference/simia-landing.reference.html   (landing statis asli, acuan desain)
```
