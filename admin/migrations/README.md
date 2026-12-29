# Admin database migrations

**Primary deployment guide (cPanel):** `deploy/DEPLOY_CPANEL.md` — includes full SQL export in `deploy/database/amiraccessori_production.sql`.

## Rules

- Run only against a **local** MySQL copy (XAMPP).
- Never run against the live hosted database from development.
- Scripts are additive and safe to re-run where noted.

## 001 — price_audit_log

Creates the audit table used by **Bulk Price Manager**.

```bash
C:\xampp\mysql\bin\mysql.exe -u root amiraccessori < admin/migrations/001_price_audit_log.sql
```

The admin app also auto-creates this table on first visit to `bulk-prices.php` if missing.

## 002 — ecommerce foundation

Adds `stock` to all product tables, `order_code` / `unit_price` / `line_total` / `shipping_cost` / `choice` on `sell`, and `choice` on `sabad`.

Prefer letting the storefront/admin bootstrap apply this safely:

```bash
C:\xampp\php\php.exe scripts/_schema_check.php
```

Or run `admin/migrations/002_ecommerce_foundation.sql` on **local** MySQL only (MariaDB 10.3.3+ for `IF NOT EXISTS` on columns).

### Environment-based database config

- **Single connection:** `includes/db.php` (admin loads the same file via `admin/includes/db.php`).
- **Secrets:** set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_CHARSET=utf8mb4`, and `APP_TIMEZONE=Asia/Tehran` in a **`.env`** file on the server (copy from `.env.example` or `env.example`). Never commit `.env`.
- **Local XAMPP:** use `.env` or `.env.local` with `DB_NAME=amiraccessori`, `DB_USER=root`, empty password — or omit `.env` to use those defaults.
- **Production (cPanel):** create `.env` on the host with the panel’s MySQL database name, user, and password (`DB_HOST` is usually `localhost` on shared hosting). Without `.env`, the app defaults to local XAMPP names (`amiraccessori` / `root`) and the storefront will show **«سرویس موقتاً در دسترس نیست»** (HTTP 503).
- **PHP:** 7.4+ with `mysqli` (8.0+ recommended). If the host runs PHP 7.4, deploy includes `env.php` polyfills for string helpers.
- **Legacy production schema:** hosted dumps may use `users.password` (app expects `pass`) and `sell.date` (app expects `sell_date`). First web request runs additive `store_ensure_schema()` to add `pass` / `sell_date` and ecommerce columns without dropping data.
- **Verify (read-only):** `C:\xampp\php\php.exe scripts/_db_verify.php`
- Project `.htaccess` denies HTTP access to `.env` files when Apache serves the repo root.

### Pre-deploy checklist (mandatory)

1. Work against a **local** DB copy only — use local `.env`; do not put production `DB_PASSWORD` in Git or in PHP source files.
2. Import a fresh production dump into local `amiraccessori` if you need realistic data.
3. Run `scripts/_schema_check.php` (or migration `001` + `002`) and confirm `stock`, `order_code`, `unit_price`, `line_total`, `shipping_cost`, `choice`, and `payment_transactions` exist.
4. Confirm product images exist under `images/products/`.
5. Smoke-test storefront: home, shop, product detail, cart, checkout, payment confirm, dashboard.
6. Smoke-test admin: login, products list/create/edit, bulk prices (with explicit selection), orders status update, uploads.
7. Run PHP lint across changed files before uploading to Hostiran.
8. Upload code only after local verification; apply schema via the PHP bootstrap path on first request (preferred) rather than risky manual ALTERs on live unless you have a backup.

## Product schema

Existing product tables (`pods_products`, `vape_products`, etc.) are **intentionally unchanged**.  
The storefront depends on the category-as-table model via the `miz` column.

## Importing a hosted database dump

1. Export the production database from the host (phpMyAdmin / mysqldump).
2. Create/use local DB `amiraccessori`.
3. Import the dump into the local DB.
4. Run `001_price_audit_log.sql` (optional but recommended).
5. Point local `.env` at the imported copy (`DB_NAME=amiraccessori`); both storefront and admin use `includes/db.php`.
6. Verify product counts and image filenames under `images/products/`.

No destructive table drops are required for the redesigned admin panel.

## Product-only legacy import (safe)

When the dump must **not** overwrite local users/orders/admin, use the staged product migrator instead of a full import:

1. Backup local DB (`mysqldump amiraccessori`).
2. Sanitize newer MariaDB collations if needed (see `DataBase/amiracce_amirshop_sanitized.sql`).
3. Import dump into a staging database (e.g. `amiracce_legacy_stage`).
4. Run `C:\xampp\php\php.exe scripts\migrate_legacy_products.php` (supports `--dry-run`).
5. Review `storage/backups/legacy_product_image_report.md` and copy missing files into `images/products/`.
6. Full write-up: `storage/backups/LEGACY_PRODUCT_MIGRATION_REPORT.md`.
