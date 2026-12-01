# Deployment

Hosting has not been chosen yet, so this guide covers both **cPanel shared hosting** and a **VPS** (Ubuntu + Nginx or Apache). Both need PHP 8.2+, MySQL 8 / MariaDB 10.4+, Composer, and Node 20+ (Node only to build assets; you can also build locally and upload `public/build`).

PHP extensions: `bcmath ctype curl fileinfo gd intl mbstring openssl pdo_mysql tokenizer xml zip`, plus **OPcache enabled**.

---

## Production `.env` (both options)
```
APP_NAME="Dream Trips Ireland"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dreamtripsireland.com
APP_TIMEZONE=Europe/Dublin

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database        # see "Queue" below; `sync` also works (CRM sync then runs inline after saving)

MAIL_MAILER=smtp                 # plus MAIL_HOST / PORT / USERNAME / PASSWORD / FROM_ADDRESS
ENQUIRY_NOTIFY_EMAILS=sales@yourdomain.com

ADMIN_SEED_EMAIL=you@yourdomain.com
ADMIN_SEED_PASSWORD=<long unique password, used once by the seeder>

RECAPTCHA_SITE_KEY=<v2 checkbox site key for the live domain>
RECAPTCHA_SECRET_KEY=<v2 checkbox secret>

GHL_API_TOKEN=<Private Integration token>
GHL_LOCATION_ID=<location id>
```
**Important:** with Google's public test reCAPTCHA keys, production **rejects every form submission** (fail closed). Create real v2 "I'm not a robot" keys at https://www.google.com/recaptcha/admin for the live domain.

---

## Option A — cPanel shared hosting
1. **Create the database** (MySQL Databases): database plus user with ALL PRIVILEGES. Use utf8mb4.
2. **Upload the code** *outside* `public_html`, e.g. `/home/USER/dreamtrips/`, via Git (cPanel → Git Version Control) or SFTP. Exclude `node_modules`, `vendor` and `.env`.
3. **Point the domain at `public/`.** Either set the domain's document root to `/home/USER/dreamtrips/public` (cPanel → Domains), or, if that's impossible, replace `public_html` with a symlink: `ln -s /home/USER/dreamtrips/public /home/USER/public_html`.
4. **Select PHP 8.2+** (MultiPHP Manager) and enable the extensions above (Select PHP Version → Extensions). Turn on OPcache.
5. **Terminal** (cPanel → Terminal, or SSH):
   ```bash
   cd ~/dreamtrips
   composer install --no-dev --optimize-autoloader
   cp .env.example .env && nano .env        # production values above
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize                     # caches config, routes, views
   ```
   Assets: run `npm ci && npm run build` locally (or on the server if Node is available) and upload `public/build/`.
6. **Cron** (cPanel → Cron Jobs, every minute) for the scheduler and queue:
   ```
   * * * * * cd /home/USER/dreamtrips && php artisan schedule:run >> /dev/null 2>&1
   * * * * * cd /home/USER/dreamtrips && php artisan queue:work --stop-when-empty --tries=5 >> /dev/null 2>&1
   ```
7. **SSL:** cPanel → SSL/TLS Status → AutoSSL. Then force HTTPS (cPanel → Domains → Force HTTPS Redirect).
8. **Permissions:** `storage/`, `bootstrap/cache/` and `public/images/uploads/` must be writable by PHP (usually 755 directories / 644 files under cPanel suPHP/LSAPI).

The repository's `public/.htaccess` already handles front-controller rewrites, WordPress-style trailing-slash URLs, gzip, and long cache headers for images and fingerprinted assets.

## Option B — VPS (Ubuntu 24.04, Nginx + PHP-FPM)
```bash
sudo apt install nginx mysql-server php8.3-fpm php8.3-{mysql,gd,intl,mbstring,xml,zip,curl,bcmath} unzip git
# Composer + Node 20 from their official installers
sudo mkdir -p /var/www/dreamtrips && sudo chown $USER /var/www/dreamtrips
git clone <repo> /var/www/dreamtrips && cd /var/www/dreamtrips
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env && nano .env && php artisan key:generate
php artisan migrate --seed --force && php artisan storage:link && php artisan optimize
sudo chown -R www-data:www-data storage bootstrap/cache public/images/uploads
```
Nginx server block (essentials):
```nginx
server {
    server_name dreamtripsireland.com www.dreamtripsireland.com;
    root /var/www/dreamtrips/public;
    index index.php;
    gzip on; gzip_types text/css application/javascript application/json image/svg+xml;
    location ~* \.(webp|png|jpe?g|svg|woff2)$ { expires 30d; add_header Cache-Control "public"; }
    location /build/assets/ { expires 1y; add_header Cache-Control "public, immutable"; }
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ { include snippets/fastcgi-php.conf; fastcgi_pass unix:/run/php/php8.3-fpm.sock; }
    location ~ /\.(?!well-known) { deny all; }
}
```
Then run `sudo certbot --nginx` for HTTPS. Install a queue worker with Supervisor (`php artisan queue:work --tries=5 --backoff=60`) and the scheduler cron (`* * * * * php /var/www/dreamtrips/artisan schedule:run`).

---

## After the first deploy
1. Log in at `/admin` and change the seeded password (or create named admin users), then remove `ADMIN_SEED_PASSWORD` from `.env`.
2. **Site settings:** legal company name, GTM ID, notify emails, review figures, and the magazine PDF if you have one.
3. `php artisan ghl:setup`, then `php artisan ghl:test` (see GHL_INTEGRATION.md).
4. Submit a real test enquiry. Check that it reaches **Enquiries**, the notification email and GoHighLevel, and that GTM Preview shows `enquiry_submit` and `generate_lead`.
5. Check `https://domain/robots.txt` (no `Disallow: /` in production) and submit `https://domain/sitemap.xml` to Google Search Console.
6. Run PageSpeed Insights on the live URL (see the performance notes in the final report).

## Updating
```bash
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build            # or upload public/build
php artisan migrate --force
php artisan optimize               # re-cache; run `php artisan optimize:clear` first if something looks stale
php artisan queue:restart
```
`PageSeeder` **overwrites** page content. Never run `db:seed` on production after editors have started using the admin.

## Backups
Back up the database daily (cPanel Backup or `mysqldump`), along with `public/images/uploads/` and `.env`.
