#!/usr/bin/env bash
# Pertemuan 14 - Deployment PERTAMA kali (jalankan di server)
# Pemakaian:  bash deploy/deploy.sh <url-repo-git> [folder]
set -euo pipefail

REPO="${1:?Isi URL repo: bash deploy/deploy.sh <repo> [folder]}"
DIR="${2:-/var/www/app}"
WEB_USER="www-data"

# 1. Ambil kode
git clone "$REPO" "$DIR"
cd "$DIR"

# 2. Install dependency (tanpa paket dev)
composer install --no-dev --optimize-autoloader

# 3. Siapkan .env & APP_KEY
cp deploy/.env.production.example .env
php artisan key:generate
echo ">> Edit .env sekarang (APP_URL, DB_*, API_TOKEN) lalu tekan Enter"
read -r _

# 4. Migrasi database
php artisan migrate --force

# 5. Storage link
php artisan storage:link

# 6. Build aset (Vite)
if [ -f package.json ]; then
  npm ci
  npm run build
fi

# 7. Izin folder
sudo chown -R "$USER":"$WEB_USER" "$DIR"
sudo chmod -R ug+rwx "$DIR/storage" "$DIR/bootstrap/cache"
sudo chmod 640 "$DIR/.env"

# 8. Optimasi
php artisan optimize

echo "✓ Deploy selesai"
