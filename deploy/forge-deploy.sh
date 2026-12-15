#!/usr/bin/env bash
# Paste into Forge → Site → Deployment Script.
# Canonical copy: keep Forge in sync with this file.
set -euo pipefail

cd "${FORGE_SITE_PATH:-$(pwd)}"

git fetch origin "${FORGE_SITE_BRANCH:-main}"
git reset --hard "origin/${FORGE_SITE_BRANCH:-main}"

# Forge concatenates an absolute web_directory onto root_path, so nginx
# looks in current/home/forge/camt/current/public. Point that at Laravel public.
mkdir -p "$(pwd)/home/forge/camt/current"
ln -sfn "$(pwd)/public" "$(pwd)/home/forge/camt/current/public"

$FORGE_COMPOSER install --no-dev --optimize-autoloader --no-interaction

if [[ -f package-lock.json ]]; then npm ci; else npm install; fi
npm run build

mkdir -p database
touch database/database.sqlite

$FORGE_PHP artisan storage:link --force 2>/dev/null || true
$FORGE_PHP artisan migrate --force

$FORGE_PHP artisan config:cache
$FORGE_PHP artisan route:cache
$FORGE_PHP artisan view:cache

$FORGE_PHP artisan up
