#!/usr/bin/env bash
# Pertemuan 14 - Deploy UPDATE aplikasi (jalankan di server, dari root proyek)
# Pemakaian:  bash deploy/update.sh
set -euo pipefail

# Pastikan maintenance mode dicabut walau ada langkah yang gagal
trap 'php artisan up' EXIT

php artisan down                          # 1. Aktifkan maintenance
git pull                                  # 2. Tarik kode terbaru
composer install --no-dev --optimize-autoloader   # 3. Update dependency

if [ -f package.json ]; then
  npm ci && npm run build
fi

php artisan migrate --force               # 4. Migrasi
php artisan optimize                      #    & cache (config, route, view, event)
php artisan queue:restart                 #    Worker memuat kode baru

echo "✓ Update selesai"                  # 5. artisan up dijalankan oleh trap
