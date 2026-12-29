# AmirAccessori — cPanel shared hosting deployment

This guide matches the **current** application and the SQL export in `deploy/database/amiraccessori_production.sql`.  
Mandatory technical migrations checklist: `admin/migrations/README.md`.

## Requirements

| Item | Requirement |
|------|-------------|
| PHP | **7.4+** (8.0+ recommended) |
| Extensions | `mysqli`, `mbstring`, `json`, `session`, `openssl`, `curl` |
| Database | MySQL **5.7+** or MariaDB **10.3+** |
| Access | cPanel File Manager + phpMyAdmin (SSH/Composer **not** required) |

## What to upload

**Recommended:** extract `deploy/amiraccessori-deploy.zip` into `public_html/`.  
The ZIP already contains a **placeholder** `.env` in the **same folder as `index.php`** (no real passwords).

Manual upload is also fine — see `deploy/UPLOAD_MANIFEST.txt`.

**Do not upload** from your dev machine: `.git/`, `node_modules/`, local `.env.local`, `DataBase/`, SQL backups, logs.

## Step 1 — Database on cPanel

1. **cPanel → MySQL® Databases**
2. Create a database (example: `amiracce_amirshop`) — note the **full prefixed name**.
3. Create a database user and a **strong password**.
4. **Add User To Database** → grant **ALL PRIVILEGES**.

## Step 2 — Import SQL

1. **phpMyAdmin** → select your database.
2. **Import** → choose `deploy/database/amiraccessori_production.sql`.
3. Wait for success (no errors). This loads the same schema and data as your local source database.

## Step 3 — Edit `.env` (included in the ZIP)

After extraction, open **`.env`** beside `index.php` in File Manager → **Edit**.

Replace every **`CHANGE_ME_…`** value with your real hosting settings:

| Key | Typical production value |
|-----|---------------------------|
| `DB_HOST` | `localhost` (on most cPanel hosts) |
| `DB_NAME` | Full database name from Step 1 |
| `DB_USER` | Full database user from Step 1 |
| `DB_PASSWORD` | User password from cPanel |
| `DB_CHARSET` | `utf8mb4` (already set) |
| `APP_TIMEZONE` | `Asia/Tehran` |
| `APP_ENV` | `production` (already set) |
| `STORE_APP_SECRET` | Random string — generate locally: `php scripts/generate_app_secret.php` |
| `STORE_PAYMENT_DRIVER` | `simulated` until Zarinpal credentials exist |
| `STORE_SMS_DRIVER` | `simulated` until Kavenegar credentials exist |

Until placeholders are replaced, the site shows a **configuration required** page (not a working shop).  
`.htaccess` blocks public HTTP access to `.env`.

## Step 4 — PHP version

**cPanel → Select PHP Version** (or MultiPHP):

- Choose PHP 8.0+ if available, otherwise 7.4.
- Enable extensions listed above.

## Step 5 — Permissions

| Path | Permission |
|------|------------|
| Folders | `755` |
| PHP files | `644` |
| `.env` | `640` or `600` (readable by PHP, not world-readable) |
| `images/products/` | `755` (writable only if admin uploads fail — then `775` if host allows) |

## Step 6 — Post-deploy tests

Follow `deploy/POST_DEPLOY_CHECKLIST.md`.

Quick checks:

- `https://yourdomain.com/` → homepage (not 503).
- `https://yourdomain.com/admin/` → admin login.
- Add to cart / checkout while logged in.

Read-only CLI on server (if `php` is available in cron/terminal):

```bash
php scripts/_db_verify.php
```

## Troubleshooting

| Symptom | Action |
|---------|--------|
| Persian “سرویس موقتاً…” or setup page | Fix `.env` in site root; confirm DB user is assigned to DB. |
| Blank / 500 error | cPanel **Errors** / `error_log`; search `[AmirAccessori]`. |
| Images missing | Re-upload `images/products/`. |
| SMS / Zarinpal | Set drivers + API keys in `.env`; until then `simulated` drivers are used (dev-friendly). |

## Regenerate database export (local XAMPP)

```bash
C:\xampp\php\php.exe scripts\export_production_database.php
```

Output: `deploy/database/amiraccessori_production.sql`

## Recovery

See `deploy/RECOVERY.md`.