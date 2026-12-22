# cPanel Deployment & First-Time Setup Guide (`tfhsin.org`)

GitHub Actions (`.github/workflows/deploy-cpanel.yml`) automatically installs Composer production dependencies, compiles Vite assets, uploads `release.zip` via cPanel HTTPS API (port 2083), and auto-extracts directly into `/home/tfhsinor/staging.tfhsin.org` on every push to `main`.

> **Protected on cPanel:** `.env`, `storage/app/public/` (uploaded blog photos & PDFs), logs, sessions, and `public/storage` are **excluded** from `release.zip` so live config and staff uploads are never overwritten.

---

## One-Time Production `.env` Setup (in cPanel File Manager)

1. Open **cPanel → File Manager** and navigate to `/home/tfhsinor/staging.tfhsin.org`.
2. Create a file named `.env` (make sure **"Show Hidden Files (dotfiles)"** is enabled in File Manager Settings).
3. Paste the template below and fill in your real MySQL credentials (from **Database Wizard**) and an `APP_KEY`:

```env
APP_NAME="Twinning for Health Support Initiative Nigeria (THSIN)"
APP_ENV=production
APP_KEY=base64:GENERATE_WITH_ARTISAN_OR_REPLACE_ME
APP_DEBUG=false
APP_URL=https://staging.tfhsin.org

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=YOUR_CPANEL_DB_NAME
DB_USERNAME=YOUR_CPANEL_DB_USER
DB_PASSWORD="YOUR_CPANEL_DB_PASSWORD"

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=mail.tfhsin.org
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=info@tfhsin.org
MAIL_PASSWORD="YOUR_EMAIL_PASSWORD"
MAIL_FROM_ADDRESS="info@tfhsin.org"
MAIL_FROM_NAME="THSIN Nigeria"
```

---

## One-Time Database Migration & Storage Link (Without Web Terminal)

Since shared cPanel has no web Terminal icon, use **cPanel → Advanced → Cron Jobs** once:

1. Under **Add New Cron Job**, pick **Once Per Minute (`* * * * *`)** temporarily, and paste this command:
   ```bash
   /usr/local/bin/php /home/tfhsinor/staging.tfhsin.org/artisan key:generate --force && /usr/local/bin/php /home/tfhsinor/staging.tfhsin.org/artisan migrate --seed --force && /usr/local/bin/php /home/tfhsinor/staging.tfhsin.org/artisan storage:link && /usr/local/bin/php /home/tfhsinor/staging.tfhsin.org/artisan optimize
   ```
   *(If your host uses CloudLinux alt-php 8.3, replace `/usr/local/bin/php` with `/opt/alt/php83/usr/bin/php`.)*
2. Wait **1 minute** for it to execute, verify your site loads, and **immediately delete that one-time Cron Job**.
3. *(Optional ongoing scheduler)* Add a standard Laravel scheduler cron job (`* * * * *`):
   ```bash
   /usr/local/bin/php /home/tfhsinor/staging.tfhsin.org/artisan schedule:run >> /dev/null 2>&1
   ```
