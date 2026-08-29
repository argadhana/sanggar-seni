#!/usr/bin/env bash

set -Eeuo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
COMPOSE_FILE="${COMPOSE_FILE:-compose.production.yaml}"
ENV_FILE="${ENV_FILE:-.env}"
APP_SERVICE="${APP_SERVICE:-app}"
DEFAULT_BRANCH="${DEPLOY_BRANCH:-}"
SKIP_PULL="${SKIP_PULL:-0}"
SKIP_BUILD="${SKIP_BUILD:-0}"

cd "$ROOT_DIR"

log() {
    printf '\n[%s] %s\n' "$(date '+%Y-%m-%d %H:%M:%S')" "$*"
}

fail() {
    printf '\n[ERROR] %s\n' "$*" >&2
    exit 1
}

require_command() {
    command -v "$1" >/dev/null 2>&1 || fail "Command '$1' tidak ditemukan."
}

compose() {
    docker compose -f "$COMPOSE_FILE" "$@"
}

if [[ ! -f "$COMPOSE_FILE" ]]; then
    fail "File compose production tidak ditemukan: $COMPOSE_FILE"
fi

if [[ ! -f "$ENV_FILE" ]]; then
    if [[ -f ".env.production.example" ]]; then
        cp .env.production.example "$ENV_FILE"
        fail "File $ENV_FILE belum ada. Saya sudah menyalin dari .env.production.example. Lengkapi credential rahasia dulu, lalu jalankan ulang ./deploy.sh."
    fi

    fail "File $ENV_FILE belum ada."
fi

require_command docker
require_command git

mkdir -p docker/wa-gateway/wa_credentials docker/wa-gateway/media

set -a
# shellcheck disable=SC1090
source "$ENV_FILE"
set +a

required_vars=(
    APP_KEY
    APP_URL
    DB_DATABASE
    DB_USERNAME
    DB_PASSWORD
)

for var_name in "${required_vars[@]}"; do
    if [[ -z "${!var_name:-}" ]]; then
        fail "Variabel wajib '$var_name' belum diisi di $ENV_FILE"
    fi
done

if [[ "${APP_ENV:-}" != "production" ]]; then
    fail "APP_ENV harus 'production' di $ENV_FILE"
fi

if [[ "${APP_DEBUG:-}" != "false" ]]; then
    fail "APP_DEBUG harus 'false' di $ENV_FILE"
fi

if [[ "$SKIP_PULL" != "1" ]] && git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
    current_branch="$DEFAULT_BRANCH"
    if [[ -z "$current_branch" ]]; then
        current_branch="$(git rev-parse --abbrev-ref HEAD)"
    fi

    log "Mengambil update terbaru branch '$current_branch'"
    git fetch --all --prune
    git checkout "$current_branch"
    git pull --ff-only origin "$current_branch"
fi

log "Validasi konfigurasi Docker Compose"
compose config >/dev/null

if [[ "$SKIP_BUILD" == "1" ]]; then
    log "Menyalakan service tanpa build ulang"
    compose up -d
else
    log "Build image application production"
    compose build "$APP_SERVICE"

    log "Menyalakan seluruh service production"
    compose up -d
fi

log "Menunggu database siap"
for attempt in {1..30}; do
    if compose exec -T pgsql pg_isready -q -d "${DB_DATABASE}" -U "${DB_USERNAME}"; then
        break
    fi

    if [[ "$attempt" == "30" ]]; then
        fail "Database belum siap setelah menunggu 30 percobaan."
    fi

    sleep 2
done

log "Menjalankan migrasi"
compose exec -T "$APP_SERVICE" php artisan migrate --force

log "Menyiapkan storage link"
compose exec -T "$APP_SERVICE" php artisan storage:link || true

log "Membersihkan cache lama"
compose exec -T "$APP_SERVICE" php artisan optimize:clear

log "Membangun cache production"
compose exec -T "$APP_SERVICE" php artisan optimize

log "Status container"
compose ps

log "Deploy selesai"
cat <<EOF

Ringkasan:
- APP_URL: ${APP_URL}
- Branch: $(git rev-parse --abbrev-ref HEAD 2>/dev/null || printf 'n/a')
- Compose: ${COMPOSE_FILE}

Pengecekan cepat yang disarankan:
1. Buka ${APP_URL}
2. Cek login admin di ${APP_URL}/admin/login
3. Cek status container: docker compose -f ${COMPOSE_FILE} ps
4. Cek log app: docker compose -f ${COMPOSE_FILE} logs -f app
5. Jika perlu akses wa-gateway:
   ssh -L 5001:127.0.0.1:5001 deploy@103.146.203.229
   lalu buka http://127.0.0.1:5001/dashboard

EOF
