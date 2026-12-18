#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"
command -v php >/dev/null || { echo "Erreur : PHP 8.2+ est requis."; exit 1; }
command -v composer >/dev/null || { echo "Erreur : Composer est requis."; exit 1; }
command -v npm >/dev/null || { echo "Erreur : Node.js et npm sont requis."; exit 1; }
php -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' || { echo "Erreur : PHP 8.2+ est requis."; exit 1; }
for ext in pdo_sqlite sqlite3 openssl mbstring fileinfo; do php -m | grep -qi "^${ext}$" || { echo "Erreur : extension PHP $ext manquante."; exit 1; }; done
mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
test -f database/database.sqlite || touch database/database.sqlite
test -f .env || cp .env.example .env
composer install --no-interaction --prefer-dist
if ! grep -Eq '^APP_KEY=base64:.+' .env; then php artisan key:generate --force; fi
php artisan optimize:clear
php artisan migrate --force
npm install --no-audit --no-fund
npm run build
chmod -R ug+rwx storage bootstrap/cache database
echo "Installation terminée. Lancez : php artisan serve"
echo "Puis ouvrez : http://127.0.0.1:8000"
