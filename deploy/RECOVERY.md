# Backup and recovery

## Before each deploy

1. **cPanel → phpMyAdmin → Export** — full SQL dump of the live database.
2. Download a copy of `public_html` (or at least `.env` and `images/products/`).

## If the site breaks after code upload

1. Restore previous PHP files from your backup zip.
2. Do **not** re-import SQL unless the database was corrupted.
3. Check `.env` still exists in the document root with correct `DB_*` values.

## If the database must be restored

1. phpMyAdmin → database → **Import** your last good `.sql` backup.
2. Re-apply `.env` credentials (import does not change MySQL users).
3. Run `scripts/_db_verify.php` if PHP CLI is available.

## Local re-export after data changes

```bash
php scripts/export_production_database.php
```

Upload the new `deploy/database/amiraccessori_production.sql` only when you intend to **replace** hosted data (take a host backup first).