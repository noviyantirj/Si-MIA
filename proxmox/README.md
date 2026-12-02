# Deploy Si MIA di Proxmox VE

**Kelompok 3 — Si MIA (Sistem Manajemen Inventaris Alat) · Laboratorium / RT-RW**
**Judul Proyek:** Otomatisasi Deployment Sistem Manajemen Inventaris Alat Menggunakan CapRover
**Tech Stack:** CapRover + PHP (Laravel) + MariaDB → varian **Proxmox + Docker Compose**

Semua perintah copy-paste di bawah dijalankan **di dalam** LXC/VM Debian 12 (bukan di shell Proxmox host), sebagai **root**.

---

## 1) Siapkan LXC/VM di Proxmox

**Opsi A — LXC (ringan):**
1. Proxmox → `Create CT` → Template **Debian 12** → mulai.
2. Bila Docker di dalam LXC, aktifkan fitur nesting/keyctl pada CT (sebagai root di Proxmox host):
   ```bash
   pct set <CTID> --features nesting=1,keyctl=1
   pct reboot <CTID>
   ```
   Atau pilih **Privileged container**. (Docker-in-LXC butuh ini.)
3. Masuk CT, lanjut ke langkah 2.

**Opsi B — VM:** buat VM Debian 12, install OS, masuk, lanjut ke langkah 2. (Paling andal untuk Docker.)

---

## 2) COPY-PASTE satu perintah

**Syarat:** repo GitHub **sudah di-push** (lihat §4) & **public** (atau clone manual §3).
Repo: `https://github.com/noviyantirj/Si-MIA`.

```bash
bash -c "$(curl -fsSL https://raw.githubusercontent.com/noviyantirj/Si-MIA/main/proxmox/install.sh)"
```

> Repo harus sudah di-rename oleh owner menjadi `Si-MIA` agar URL di atas aktif. URL lama tetap di-redirect GitHub setelah rename.

Script ini:
- pasang **Docker** + **git** bila belum ada;
- clone/update repo ke `/opt/simia-inventaris` (`BRANCH=main`, `APP_DIR` override via env);
- buat **`.env`** (root repo) dengan **APP_KEY acak** + **password MariaDB acak**, `chmod 600`, **tidak di-commit**;
- `docker compose --env-file .env -f proxmox/docker-compose.yml up -d --build app nginx mariadb` → **app Laravel** + **Nginx reverse proxy** + **MariaDB 11**;
- menjalankan **Cloudflare Tunnel** jika `CLOUDFLARE_TUNNEL_TOKEN` diisi;
- `php artisan migrate --force` + `db:seed --force`;
- cetak URL.

**Buka website:** `http://<IP-LXC/VM>:8080` (Nginx → app Laravel)
Dashboard: `http://<IP-LXC/VM>:8080/dashboard`
Admin: isi `ADMIN_EMAIL`, `ADMIN_USERNAME`, `ADMIN_PASSWORD` di `.env` lalu jalankan `php artisan db:seed --force`; tidak ada kredensial default.

---

## 3) Alternatif: clone manual lalu jalankan

```bash
apt-get update -y && apt-get install -y git curl ca-certificates
git clone https://github.com/noviyantirj/Si-MIA.git /opt/simia-inventaris
bash /opt/simia-inventaris/proxmox/install.sh
```

Repo private? Clone dulu dengan kredensial Anda, lalu `bash proxmox/install.sh`. **Jangan** taruh token GitHub di `.env`, log, atau commit.

---

## 4) Upgrade codingan ke GitHub dulu

Dari PC tempat repo ini dibuat (Windows PowerShell), push aman:

```powershell
cd C:\Users\Novianti\simia-inventaris
.\push-secure.ps1
```

`push-secure.ps1` meminta **PAT** lewat prompt tersembunyi, tidak menyimpan token, tidak force-push. Setelah `git push` berhasil ke `main`, baru perintah §2 di Proxmox bisa dijalankan.

---

## 5) Kelola / update

```bash
cd /opt/simia-inventaris
docker compose --env-file .env -f proxmox/docker-compose.yml ps
docker compose --env-file .env -f proxmox/docker-compose.yml logs -f app
docker compose --env-file .env -f proxmox/docker-compose.yml restart app

# update dari GitHub
git pull
docker compose --env-file .env -f proxmox/docker-compose.yml up -d --build app nginx mariadb
docker compose --env-file .env -f proxmox/docker-compose.yml exec -T app php artisan migrate --force

# auto-deploy pull-based (opsional, cron setiap 2 menit)
# Lihat scripts/auto-deploy.sh dan pasang di server:
#   cp scripts/auto-deploy.sh /home/<user>/simia-auto-deploy.sh
#   chmod +x /home/<user>/simia-auto-deploy.sh
#   (crontab -l 2>/dev/null; echo '*/2 * * * * /home/<user>/simia-auto-deploy.sh') | crontab -
```

---

## 6) Env & keamanan

`.env` di **root repo** (dihasilkan, **di-ignore**, `chmod 600`) berisi `APP_KEY`, `DB_PASSWORD`, `MARIADB_ROOT_PASSWORD`. **Jangan commit.**
Edit `.env` lalu `docker compose --env-file .env -f proxmox/docker-compose.yml up -d` (tanpa rebuild) untuk restart dengan env baru; `APP_KEY` change membuat session lama invalid.

**Reverse proxy/HTTPS:** stack ini sudah menyertakan **Nginx** lokal di depan app (`nginx/default.conf`). Port Nginx hanya di-publish ke `127.0.0.1`; arahkan **Cloudflare Tunnel** ke `http://127.0.0.1:8080` (atau port `PORT` Anda). HTTPS diterminasi di Cloudflare; origin tetap HTTP di dalam tunnel. `APP_DEBUG=false`, `APP_ENV=production`.

**Auth sudah dipasang** (session login + role `admin`/`peminjam`). Route aplikasi dilindungi `auth`; aksi pengelolaan dibatasi `role:admin`. Registrasi publik dibuka untuk peminjam. Isi `ADMIN_EMAIL`, `ADMIN_USERNAME`, `ADMIN_PASSWORD` di `.env` lalu jalankan `php artisan db:seed --force`; tidak ada password default. Gunakan HTTPS/reverse proxy di produksi. Jangan expose `:8080` publik tanpa proteksi.

---

## 7) CapRover vs varian ini

Proyek ini tetap **CapRover-ready**: root `Dockerfile` + `captain-definition` (`schemaVersion 2`, `dockerfilePath=Dockerfile`) + `docker-compose.yml`. 
- **Varian ini:** pure **Docker Compose di Proxmox** (tanpa CapRover), cocok paste-satu-perintah.
- **CapRover di Proxmox:** pasang CapRover, deploy repo dengan `captain-definition`, sediakan app **MariaDB**, set env `APP_KEY`, `APP_URL`, `DB_*`. Dokumentasi lengkap di `README.md` root.

---

## 8) CI/CD dan auto-deploy

- **CI GitHub Actions:** `.github/workflows/ci.yml` menjalankan `composer install`, `php artisan key:generate`, dan `php artisan test --compact` pada setiap push/PR ke `main`.
- **CD pull-based:** `scripts/auto-deploy.sh` dipasang sebagai cron di VM. Setiap 2 menit ia mengambil `origin/main`, build image lite, recreate container `app`, dan health check ke `http://127.0.0.1:PORT/login`. Jika gagal, image rollback otomatis dipakai.
- **Bukan CapRover auto-deploy:** mekanisme ini tidak memakai webhook CapRover; CapRover tetap opsi terpisah yang belum dipasang di server ini.

---

## Pemecahan masalah

- `docker compose` not found → pastikan `docker-compose-plugin`; atau `docker-compose`.
- Docker di LXC gagal → `nesting=1,keyctl=1`, atau pakai VM.
- App tidak ready → `docker compose --env-file .env -f proxmox/docker-compose.yml logs -f app`; `... exec -T app php artisan migrate:status`.
- DB tidak connect → `... ps`; `... exec mariadb healthcheck.sh --connect`; cek `.env` `DB_*`; host `mariadb`.
- Font/ikon tidak tampil di browser → butuh internet (Fontshare, Tailwind CDN, Iconify); bukan masalah server.
