#!/usr/bin/env bash
set -Eeuo pipefail
umask 0027

root=${OFOGH_ROOT:-/srv/ofogh}
repo=$(git -C "$(dirname "$0")" rev-parse --show-toplevel)
mkdir -p "$root/releases"
exec 9>"$root/deploy.lock"
flock -n 9 || exit 0

git -C "$repo" fetch origin main
sha=$(git -C "$repo" rev-parse FETCH_HEAD)
release="$root/releases/$sha"
previous=$(readlink -f "$root/current" || true)
[[ "$previous" != "$release" || ! -d "$release" ]] || exit 0
[[ -f "$root/shared/.env" && -d "$root/shared/storage" ]]

stage=$(mktemp -d "$root/releases/.build.XXXXXXXX")
chmod 750 "$stage"
chgrp --reference="$root/releases" "$stage"
chmod g+s "$stage"
link="$root/.current-$$"
switched=false
activate() {
    ln -sfn "$1" "$link"
    mv -Tf "$link" "$root/current"
}
cleanup() {
    local status=$?
    if ((status)); then
        if [[ "$switched" == true ]]; then
            if [[ -d "$previous" ]]; then activate "$previous"; else rm -f "$root/current"; fi
        fi
        echo "$(date -Is) Failed: $sha" >&2
    fi
    rm -rf -- "$stage"
    rm -f -- "$link"
}
trap cleanup EXIT

git -C "$repo" archive "$sha" | tar -x -C "$stage"
ln -s "$root/shared/.env" "$stage/backend/.env"
rm -rf "$stage/backend/storage"
ln -s "$root/shared/storage" "$stage/backend/storage"
(cd "$stage/frontend"; npm ci --no-audit --no-fund; npm run build; rm -rf node_modules)
(cd "$stage/backend"; composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader)
if [[ -e "$release" ]]; then rm -rf -- "$release"; fi
mv "$stage" "$release"
(
    cd "$release/backend"
    php artisan migrate --force
    php artisan config:cache
)
activate "$release"
switched=true
if [[ -n "${OFOGH_HEALTH_URL:-}" ]]; then
    curl -fsS --max-time 10 "$OFOGH_HEALTH_URL" >/dev/null
fi
(cd "$release/backend"; php artisan queue:restart)
switched=false
echo "$(date -Is) Activated: $sha"
