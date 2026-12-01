# Running the site locally with XAMPP (Windows)

Verified on Windows 11 with XAMPP 8.2 (PHP 8.2.12, MariaDB 10.4, Apache 2.4), Composer 2.11 and Node 26.

## 1. Prerequisites
- XAMPP with PHP **8.2 or newer**. Start **MySQL** in the XAMPP Control Panel; Apache is optional (see step 6).
- In `C:\xampp\php\php.ini`, make sure these lines are **not** commented out (no leading `;`):
  `extension=gd`, `extension=intl`, `extension=mbstring`, `extension=openssl`, `extension=pdo_mysql`, `extension=fileinfo`, `extension=zip`.
  GD is required for image uploads (WebP conversion). Optional but recommended: `zend_extension=opcache` and `opcache.enable=1`, which make pages roughly 3× faster.
- [Composer](https://getcomposer.org/) and [Node.js](https://nodejs.org/) 20+.

## 2. Databases
In phpMyAdmin (http://localhost/phpmyadmin) create two databases with collation **utf8mb4_unicode_ci**:
- `dreamtrips` — the site
- `dreamtrips_test` — used only by the automated tests

## 3. Install
```bash
cd C:\code\dreamtripsireland
composer install
npm install
copy .env.example .env
php artisan key:generate
```
Edit `.env`:
```
DB_DATABASE=dreamtrips
DB_USERNAME=root
DB_PASSWORD=                    # XAMPP default is empty
ADMIN_SEED_EMAIL=you@yourdomain.com
ADMIN_SEED_PASSWORD=a-long-unique-password   # at least 12 characters
```
`.env.example` contains Google's public **test** reCAPTCHA keys: the checkbox always passes, which is right for local work only.

## 4. Build the database and assets
```bash
php artisan migrate --seed      # tables + admin user + packages, pages, posts, FAQs, verified testimonials
php artisan storage:link
npm run build                   # or `npm run dev` while editing CSS/JS (hot reload)
```

## 5. Run
```bash
php artisan serve               # http://localhost:8000
```
Admin: http://localhost:8000/admin, signing in with the seeded email and password.

## 6. Optional: serve through XAMPP's Apache
Add a virtual host so the site behaves exactly like production, including `.htaccess`, gzip and cache headers. In `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:
```apache
<VirtualHost *:80>
    ServerName dreamtrips.test
    DocumentRoot "C:/code/dreamtripsireland/public"
    <Directory "C:/code/dreamtripsireland/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```
Add `127.0.0.1 dreamtrips.test` to `C:\Windows\System32\drivers\etc\hosts` (as administrator), set `APP_URL=http://dreamtrips.test`, and restart Apache.
Apache needs `mod_rewrite`, `mod_headers` and `mod_deflate`; XAMPP enables them by default.
This setup was verified with a standalone XAMPP Apache instance: pretty URLs, 301 trailing-slash redirects and gzip (homepage 366 KB → 32 KB) all work.

## 7. Tests
```bash
php artisan test
```
`phpunit.xml` points at `dreamtrips_test` and sets throw-away admin and reCAPTCHA values. Tests never touch `dreamtrips`.

## Troubleshooting
| Symptom | Fix |
|---|---|
| `could not find driver` | Enable `extension=pdo_mysql` in php.ini |
| Image upload says "Unsupported image type" | Enable `extension=gd` (WebP support is built into XAMPP's GD) |
| Styles missing / Vite manifest error | Run `npm run build` (or keep `npm run dev` running) |
| Fonts 404 after a build; the CSS contains `url(../../../../C:/code/...)` | You built from Git Bash in a `/c/...` path (drive-letter case mismatch). Run `npm run build` from PowerShell or cmd in `C:\code\dreamtripsireland` |
| Forms always fail "confirm you are not a robot" | Tick the checkbox; check the reCAPTCHA keys in `.env` or Site settings; the server must reach google.com |
| Changes to `.env` ignored | `php artisan config:clear` |
| Page content changes in the JSON files not showing | `php artisan db:seed --class=PageSeeder` (this overwrites edits made in the admin) |
