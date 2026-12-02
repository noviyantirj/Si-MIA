#!/usr/bin/env bash
# =============================================================================
# Si MIA - Sistem Manajemen Inventaris Alat (Laboratorium / RT-RW, Kelompok 3)
# Otomatisasi Deployment Menggunakan CapRover
# Tech Stack: CapRover + PHP (Laravel) + MariaDB  ->  varian Proxmox + Docker
#
# Target: Proxmox VE -> LXC (Debian 12) ATAU VM (Debian 12), Docker-capable.
# Jalankan sebagai root di dalam LXC/VM (BUKAN di Proxmox host, kecuali Anda
# memang ingin membuat container; script ini tidak membuat LXC).
#
# COPY-PASTE (setelah repo GitHub public & sudah push):
#   bash -c "$(curl -fsSL https://raw.githubusercontent.com/noviyantirj/Si-MIA/main/proxmox/install.sh)"
#
# ATAU clone manual lalu jalankan lokal:
#   git clone https://github.com/noviyantirj/Si-MIA.git /opt/simia-inventaris
#   bash /opt/simia-inventaris/proxmox/install.sh
# =============================================================================
set -euo pipefail

REPO_URL="${REPO_URL:-https://github.com/noviyantirj/Si-MIA.git}"
BRANCH="${BRANCH:-main}"
APP_DIR="${APP_DIR:-/opt/simia-inventaris}"
PORT="${PORT:-8080}"
CLOUDFLARE_TUNNEL_TOKEN="${CLOUDFLARE_TUNNEL_TOKEN:-}"
COMPOSE_FILE_REL="proxmox/docker-compose.yml"

# Bila dijalankan dari dalam repo (bukan piped), pakai folder itu.
SELF_DIR=""
if [[ -n "${BASH_SOURCE[0]:-}" && "${BASH_SOURCE[0]}" != "bash" ]]; then
  SELF_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" 2>/dev/null && pwd || echo "")"
fi
if [[ -n "$SELF_DIR" && -f "$SELF_DIR/../artisan" ]]; then
  APP_DIR="$(cd "$SELF_DIR/.." && pwd)"
fi

log() { printf '\n\033[1m==> %s\033[0m\n' "$*"; }

# ---------- root ----------
if [[ "${EUID:-$(id -u)}" -ne 0 ]]; then
  echo "Jalankan sebagai root (sudo bash ...)." >&2
  exit 1
fi

# ---------- OS ----------
if ! command -v apt-get >/dev/null 2>&1; then
  echo "Butuh Debian/Ubuntu (apt-get) di dalam LXC/VM." >&2
  exit 1
fi

# ---------- Docker ----------
if ! command -v docker >/dev/null 2>&1; then
  log "Memasang Docker..."
  apt-get update -y
  apt-get install -y ca-certificates curl gnupg
  install -m 0755 -d /etc/apt/keyrings
  curl -fsSL https://download.docker.com/linux/debian/gpg -o /etc/apt/keyrings/docker.asc
  chmod a+r /etc/apt/keyrings/docker.asc
  echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/debian $(. /etc/os-release && echo "${VERSION_CODENAME}") stable" \
    > /etc/apt/sources.list.d/docker.list
  apt-get update -y
  apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
fi

# ---------- git ----------
if ! command -v git >/dev/null 2>&1; then
  log "Memasang git..."
  apt-get update -y
  apt-get install -y git
fi

systemctl enable --now docker 2>/dev/null || service docker start 2>/dev/null || true

# ---------- docker compose ----------
if docker compose version >/dev/null 2>&1; then
  DC=(docker compose)
elif command -v docker-compose >/dev/null 2>&1; then
  DC=(docker-compose)
else
  echo "docker compose plugin tidak ditemukan." >&2
  exit 1
fi

# ---------- clone / update ----------
log "Menyiapkan repo di $APP_DIR..."
if [[ -f "$APP_DIR/artisan" ]]; then
  # Deploy dari kode lokal (scp/tar) — tidak perlu clone GitHub.
  log "Kode aplikasi ditemukan di $APP_DIR; melewati clone GitHub."
elif [[ -d "$APP_DIR/.git" ]]; then
  git -C "$APP_DIR" fetch --all --prune
  git -C "$APP_DIR" checkout "$BRANCH"
  git -C "$APP_DIR" pull --ff-only
else
  mkdir -p "$APP_DIR"
  git clone --branch "$BRANCH" "$REPO_URL" "$APP_DIR"
fi

cd "$APP_DIR"

# ---------- .env ----------
if [[ ! -f .env ]]; then
  log "Membuat .env (secret acak, TIDAK di-commit)..."
  APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
  DB_PASSWORD="$(head -c 24 /dev/urandom | base64 | tr -d '/+=' | cut -c1-24)"
  MARIADB_ROOT_PASSWORD="$(head -c 24 /dev/urandom | base64 | tr -d '/+=' | cut -c1-24)"
  HOST_IP="$(hostname -I 2>/dev/null | awk '{print $1}')"
  HOST_IP="${HOST_IP:-127.0.0.1}"
  cat > .env <<EOF
APP_NAME="Si MIA"
APP_ENV=production
APP_KEY=${APP_KEY}
APP_DEBUG=false
APP_URL=http://${HOST_IP}:${PORT}
PORT=${PORT}
CLOUDFLARE_TUNNEL_TOKEN=${CLOUDFLARE_TUNNEL_TOKEN}

# Isi kredensial admin sebelum menjalankan db:seed.
ADMIN_NAME="Admin Si MIA"
ADMIN_EMAIL=
ADMIN_USERNAME=
ADMIN_PASSWORD=

DB_CONNECTION=mysql
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=simia_inventaris
DB_USERNAME=simia
DB_PASSWORD=${DB_PASSWORD}
MARIADB_ROOT_PASSWORD=${MARIADB_ROOT_PASSWORD}

CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
EOF
  chmod 600 .env
fi

# pastikan .env di-ignore
grep -qxF '.env' .gitignore 2>/dev/null || echo '.env' >> .gitignore

# ---------- up ----------
log "Build & jalankan container (Laravel + MariaDB + Nginx)..."
"${DC[@]}" --env-file .env -f "$COMPOSE_FILE_REL" up -d --build app nginx mariadb

if [[ -n "$CLOUDFLARE_TUNNEL_TOKEN" ]]; then
  log "Menjalankan Cloudflare Tunnel..."
  "${DC[@]}" --env-file .env -f "$COMPOSE_FILE_REL" up -d cloudflared
fi

# ---------- wait for app ----------
log "Menunggu app siap..."
for _ in $(seq 1 40); do
  if "${DC[@]}" --env-file .env -f "$COMPOSE_FILE_REL" exec -T app php artisan --version >/dev/null 2>&1; then
    break
  fi
  sleep 3
done

# ---------- migrate + seed ----------
log "Migrasi database..."
"${DC[@]}" --env-file .env -f "$COMPOSE_FILE_REL" exec -T app php artisan migrate --force || true

log "Seed data contoh (opsional)..."
"${DC[@]}" --env-file .env -f "$COMPOSE_FILE_REL" exec -T app php artisan db:seed --force || true

# ---------- output ----------
URL="$(grep '^APP_URL=' .env | cut -d= -f2-)"
cat <<EOF

============================================================
 Si MIA - Sistem Manajemen Inventaris Alat (Laboratorium / RT-RW)
 Kelompok 3 - Otomatisasi Deployment Menggunakan CapRover
 Tech Stack: CapRover + PHP (Laravel) + MariaDB

 Website:   ${URL}
 App dir:   ${APP_DIR}
 Compose:   ${COMPOSE_FILE_REL}

 Login admin: isi ADMIN_EMAIL, ADMIN_USERNAME, ADMIN_PASSWORD di .env,
   lalu jalankan db:seed sekali. Tidak ada kredensial default.
   -> ${URL}/dashboard

 Kelola:
   cd ${APP_DIR}
   ${DC[*]} --env-file .env -f ${COMPOSE_FILE_REL} ps
   ${DC[*]} --env-file .env -f ${COMPOSE_FILE_REL} logs -f app
   ${DC[*]} --env-file .env -f ${COMPOSE_FILE_REL} restart app
   ${DC[*]} --env-file .env -f ${COMPOSE_FILE_REL} exec -T app php artisan migrate --force

 Update dari GitHub:
   git -C ${APP_DIR} pull
   ${DC[*]} -f ${COMPOSE_FILE_REL} up -d --build app nginx mariadb

 PENTING:
   - .env berisi APP_KEY + password DB + kredensial admin, chmod 600, TIDAK di-commit.
   - Tidak ada kredensial admin default; isi ADMIN_* lalu jalankan db:seed.
   - Auth sudah terpasang; gunakan password admin yang kuat.
   - Verifikasi MariaDB & reverse proxy (HTTPS) Anda sendiri.
   - CapRover tetap tersedia: 'captain-definition' + 'Dockerfile'
     untuk deploy via CapRover; varian ini murni Docker Compose di Proxmox.
============================================================
EOF
