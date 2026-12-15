#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR="/home/amigo/fmautoricemill.com"
LOCK_FILE="${HOME}/.fmautoricemill-deploy.lock"
export GIT_SSH_COMMAND="ssh -i ${HOME}/.ssh/fm_autorice_deploy -o IdentitiesOnly=yes -o BatchMode=yes -o StrictHostKeyChecking=yes"

exec 9>"${LOCK_FILE}"
flock -n 9 || exit 0

cd "${APP_DIR}"
git fetch --quiet origin main

CURRENT_COMMIT="$(git rev-parse HEAD)"
TARGET_COMMIT="$(git rev-parse origin/main)"

if [[ "${CURRENT_COMMIT}" == "${TARGET_COMMIT}" ]]; then
    exit 0
fi

git merge --ff-only origin/main

COMPOSER_BIN="$(command -v composer || true)"
if [[ -z "${COMPOSER_BIN}" && -x "${HOME}/bin/composer" ]]; then
    COMPOSER_BIN="${HOME}/bin/composer"
fi
if [[ -z "${COMPOSER_BIN}" && -x "/opt/cpanel/composer/bin/composer" ]]; then
    COMPOSER_BIN="/opt/cpanel/composer/bin/composer"
fi

PHP_BIN="$(command -v php || true)"
if [[ -z "${PHP_BIN}" && -x "/usr/local/bin/php" ]]; then
    PHP_BIN="/usr/local/bin/php"
fi

if [[ -z "${COMPOSER_BIN}" || -z "${PHP_BIN}" ]]; then
    printf 'Composer or PHP CLI was not found in the cPanel environment.\n' >&2
    exit 1
fi

"${COMPOSER_BIN}" install --no-dev --prefer-dist --optimize-autoloader --no-interaction
"${PHP_BIN}" artisan migrate --force
if [[ ! -e public/storage ]]; then
    "${PHP_BIN}" artisan storage:link
fi
"${PHP_BIN}" artisan optimize:clear
"${PHP_BIN}" artisan config:cache
"${PHP_BIN}" artisan route:cache
"${PHP_BIN}" artisan view:cache

printf 'Deployed %s at %s\n' "${TARGET_COMMIT}" "$(date -u +'%Y-%m-%dT%H:%M:%SZ')"
