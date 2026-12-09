# Panduan Deployment (Pertemuan 14)

Berisi konfigurasi untuk menjalankan aplikasi ini di server production.
Semua file di folder `deploy/` bersifat tambahan; kode aplikasi tidak diubah.

| File | Fungsi |
|------|--------|
| `.env.production.example` | Template `.env` production (debug off, MySQL, HTTPS) |
| `nginx.conf` | Virtual host Nginx, root ke `public/` |
| `deploy.sh` | Deploy pertama kali (clone → install → key → migrate → storage link → optimize) |
| `update.sh` | Deploy update (down → pull → install → migrate → optimize → up) |
| `supervisor-queue.conf` | Queue worker (`QUEUE_CONNECTION=database`) |
| `crontab.txt` | Cron untuk `schedule:run` setiap menit |

## 1. Persiapan server
PHP 8.3+ (lihat `composer.json`) beserta ekstensi: `mbstring, xml, curl, zip, mysql, bcmath, gd`,
Composer, Nginx/Apache, MySQL/MariaDB, Node & NPM (build Vite), Supervisor.

## 2. Deploy pertama
```bash
git clone <repo> app && cd app
composer install --no-dev --optimize-autoloader
cp deploy/.env.production.example .env      # lalu edit isinya
php artisan key:generate
php artisan migrate --force
php artisan storage:link
npm ci && npm run build
php artisan optimize
```

## 3. Web server & izin folder
- Document root **harus** `public/` (lihat `nginx.conf`).
- `storage/` dan `bootstrap/cache/` harus dapat ditulis web server:
  ```bash
  sudo chown -R $USER:www-data storage bootstrap/cache
  sudo chmod -R ug+rwx storage bootstrap/cache
  ```
- Apache: gunakan `public/.htaccess` yang sudah ada, set `DocumentRoot` ke `public/`.

## 4. Optimasi
```bash
php artisan optimize          # config + route + view + event cache
php artisan config:clear      # jalankan jika .env berubah, lalu optimize lagi
```
Setelah `config:cache`, `env()` hanya boleh dipakai di file `config/`.

## 5. Update aplikasi
```bash
bash deploy/update.sh
```

## 6. Queue & scheduler
Salin `supervisor-queue.conf` ke `/etc/supervisor/conf.d/`, dan pasang `crontab.txt` ke cron.

## 7. Checklist keamanan
- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] HTTPS aktif (`sudo certbot --nginx -d domain.com`)
- [ ] `.env` tidak di-commit, izin `640`
- [ ] Password DB kuat; `API_TOKEN` acak panjang (bukan nilai contoh)
- [ ] Izin file seminimum mungkin
- [ ] `composer update` berkala untuk patch keamanan
- [ ] Backup rutin database dan `storage/app`
