#!/usr/bin/env bash
# Auto-deploy pull-based untuk server Si MIA.
# Dipasang sebagai cron di VM; menarik origin/main, build image lite,
# recreate container app, lalu health check. Rollback otomatis jika gagal.
set -Eeuo pipefail

APP_DIR="${APP_DIR:-/home/novi/simia-inventaris}"
DEPLOY_DIR="${DEPLOY_DIR:-/home/novi/simia-deploy}"
REPO_URL="${REPO_URL:-https://github.com/noviyantirj/Si-MIA.git}"
BRANCH="${BRANCH:-main}"
IMAGE="${IMAGE:-simia-inventaris-app}"
MARKER="${MARKER:-/home/novi/.simia-deployed-sha}"
LOCK="${LOCK:-/home/novi/.simia-auto-deploy.lock}"
LOG="${LOG:-/home/novi/simia-auto-deploy.log}"

mkdir -p "$(dirname "$LOG")"
exec >>"$LOG" 2>&1
exec 9>"$LOCK"
flock -n 9 || exit 0

log() {
    printf '[%s] %s\n' "$(date '+%F %T %Z')" "$*"
}

rollback() {
    local rollback_tag="$1"

    if [[ -n "$rollback_tag" ]]; then
        log "ROLLBACK ke $rollback_tag"
        docker tag "$rollback_tag" "$IMAGE:latest" || true
    fi

    docker compose --env-file "$APP_DIR/.env" -f "$APP_DIR/proxmox/docker-compose.yml" \
        up -d --no-build app nginx || true
}

if [[ ! -f "$APP_DIR/.env" ]]; then
    log "GAGAL: $APP_DIR/.env tidak ditemukan"
    exit 1
fi

if [[ ! -d "$DEPLOY_DIR/.git" ]]; then
    log "Clone $REPO_URL ke $DEPLOY_DIR"
    git clone --branch "$BRANCH" "$REPO_URL" "$DEPLOY_DIR"
fi

cd "$DEPLOY_DIR"
git fetch origin "$BRANCH" --quiet
TARGET="$(git rev-parse "origin/$BRANCH")"
CURRENT="$(cat "$MARKER" 2>/dev/null || true)"

if [[ "$TARGET" == "$CURRENT" ]]; then
    exit 0
fi

log "Commit baru $TARGET (sebelumnya ${CURRENT:-belum ada})"

ROLLBACK_TAG=""
if docker image inspect "$IMAGE:latest" >/dev/null 2>&1; then
    ROLLBACK_TAG="$IMAGE:rollback-auto-$(date '+%Y%m%d-%H%M%S')"
    docker tag "$IMAGE:latest" "$ROLLBACK_TAG"
fi

git reset --hard "$TARGET"

DOCKERFILE="Dockerfile.proxmox-lite"
if ! docker image inspect neobolt-inventaris-app:latest >/dev/null 2>&1; then
    DOCKERFILE="Dockerfile"
fi

if ! docker build -f "$DOCKERFILE" -t "$IMAGE:latest" .; then
    log "GAGAL build image; image latest tidak diubah"
    exit 1
fi

if ! docker compose --env-file "$APP_DIR/.env" -f "$APP_DIR/proxmox/docker-compose.yml" \
    up -d --no-build app nginx; then
    log "GAGAL recreate container"
    rollback "$ROLLBACK_TAG"
    exit 1
fi

PORT="$(grep -E '^PORT=' "$APP_DIR/.env" | tail -1 | cut -d= -f2- | tr -d '"' || true)"
PORT="${PORT:-8081}"
HEALTH_URL="http://127.0.0.1:${PORT}/login"

HTTP_CODE=""
for _ in $(seq 1 30); do
    HTTP_CODE="$(curl -sS -o /dev/null -w '%{http_code}' "$HEALTH_URL" 2>/dev/null || true)"
    if [[ "$HTTP_CODE" == "200" ]]; then
        break
    fi
    sleep 2
done

if [[ "$HTTP_CODE" != "200" ]]; then
    log "GAGAL health check ($HEALTH_URL -> ${HTTP_CODE:-no-response})"
    rollback "$ROLLBACK_TAG"
    exit 1
fi

printf '%s\n' "$TARGET" >"$MARKER"
log "SUKSES deploy $TARGET; health $HTTP_CODE; rollback tag ${ROLLBACK_TAG:-tidak ada}"

# Simpan hanya dua tag rollback-auto terbaru agar disk tidak penuh.
mapfile -t AUTO_ROLLBACK_TAGS < <(
    docker image ls "$IMAGE" --format '{{.Tag}}' 2>/dev/null \
        | grep '^rollback-auto-' \
        | sort -r \
        | tail -n +3 \
        || true
)
for tag in "${AUTO_ROLLBACK_TAGS[@]:-}"; do
    if [[ -n "$tag" ]]; then
        docker image rm "$IMAGE:$tag" >/dev/null 2>&1 || true
    fi
done
