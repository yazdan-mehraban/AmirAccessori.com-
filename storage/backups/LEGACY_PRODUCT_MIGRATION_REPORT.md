# Legacy Product Database Migration Report

**Date:** 2026-12-13  
**Source dump:** `DataBase/amiracce_amirshop.sql`  
**Local target DB:** `amiraccessori` (XAMPP only)  
**Deployment guide followed:** `admin/migrations/README.md`

---

## 1. Legacy database structure (`amiracce_amirshop`)

Tables in dump:

| Table | Role | Notes |
|-------|------|-------|
| `pods_products` | Pod systems | 46 rows (30 active) |
| `vape_products` | Vapes | 10 rows (5 active) |
| `salt_products` | Nic salts | 130 rows (111 active) |
| `juice_products` | Juices | 26 rows (25 active) — no brand/model columns in legacy |
| `iqos_products` | IQOS | 8 rows (6 active) |
| `podekbar_products` | Disposables | 58 rows (42 active) |
| `coil_products` | Coils | 1 row (1 active, test-like) |
| `podmod_products` | Pod mods | 1 row (0 active) |
| `users` | Customers | Has `password` column (current app uses `pass`) — **not migrated** |
| `admin` | Admin accounts | **not migrated** |
| `sell` / `sabad` / `address` / `favorite` | Orders/cart/etc. | **not migrated** |

Legacy product columns (typical):  
`id, title, brand, model, wat, makhzan, price, %, image, image2, del`  
No `stock`, no `list`, no ecommerce extras on `sell`/`sabad`.

Images are **filenames only** (not URLs, not BLOB).

---

## 2. Current database structure (`amiraccessori`)

Same category-as-table product model. Extra / required vs legacy:

| Addition | Purpose |
|----------|---------|
| `stock` on all product tables | Inventory (defaulted to **100** on import) |
| `list` on pods / salt / iqos / coil | Color / nicotine / resistance options (imported as empty `''`) |
| `choice` on `sabad` / `sell` | Selected option |
| `order_code`, `unit_price`, `line_total`, `shipping_cost` on `sell` | Checkout |
| `payment_transactions` | Payment adapter |
| `price_audit_log` | Admin bulk pricing |

---

## 3. Tables and records successfully migrated

**Strategy:** Stage dump in `amiracce_legacy_stage` (collations sanitized), then product-only copy via `scripts/migrate_legacy_products.php`.  
**Not** a blind replace of the live/local full database.

| Table | Inserted | Active (`del=0`) | Soft-deleted kept |
|-------|----------|------------------|-------------------|
| `pods_products` | 46 | 30 | 16 |
| `vape_products` | 10 | 5 | 5 |
| `salt_products` | 130 | 111 | 19 |
| `juice_products` | 26 | 25 | 1 |
| `iqos_products` | 8 | 6 | 2 |
| `podekbar_products` | 58 | 42 | 16 |
| `coil_products` | 1 | 1 | 0 |
| `podmod_products` | 1 | 0 | 1 |
| **Total** | **280** | **220** | **60** |

Preserved untouched: `users` (5), `admin` (1), `sell` (7), `sabad`, `address`, `favorite`, `payment_transactions` (4), `price_audit_log`.

Pre-migration backup:  
`storage/backups/amiraccessori_pre_legacy_migrate_20261213_123318.sql`

---

## 4. Skipped / incompatible items

| Item | Reason |
|------|--------|
| Legacy `users` / `admin` / `sell` / `sabad` / `address` / `favorite` | Explicitly excluded to avoid overwriting local accounts, carts, orders |
| Legacy collation `utf8mb4_uca1400_*` / `utf16_*` | Unsupported on local MariaDB — sanitized to `utf8mb4_persian_ci` for staging only |
| Legacy juice missing brand fields | Mapped to empty `brand/model/wat/makhzan` in current schema |
| Missing `list` / `stock` in dump | `list=''`, `stock=100` |
| Junk soft-deleted rows (titles like `1`, `test`, empty) | Imported for ID continuity; storefront hides via `del` |
| Active coil row `asdfsd` / deleted podmod test | Imported as in production dump (data fidelity) |

No duplicate product rows created (destination product tables cleared then filled with legacy IDs).

---

## 5. Product image directory requirements

- **Expected path:** `images/products/<filename>`
- DB stores filename only (may include spaces), e.g. `p2.jpg`, `argus a.jpg`, `ananas limo.webp`
- Admin uploads already write to the same folder

### Image audit (after migration)

| Metric | Count |
|--------|------:|
| Unique filenames referenced | 235 |
| Already present under `images/products/` | 228 |
| Missing on disk | 7 |
| Empty `image`/`image2` field occurrences | 24 |

**Missing / unresolved (mostly junk or typos):**

- `1`, `4`, `5`, `test` — invalid/test refs on soft-deleted rows
- `amirali13.peg` — typo (should likely be `.jpg`; soft-deleted duplicate exists as `amirali13.jpg`)
- `t11webp` — missing dot (`t11.webp`)
- `moelon.jpeg` — typo secondary image (`melon.jpeg` exists as primary)

Full list: `storage/backups/legacy_product_image_report.md`  
Machine-readable: `storage/backups/legacy_product_migration_report.json`

When you provide the downloaded production images, copy/overwrite into `images/products/` using the exact filenames from the DB (or fix the 3 typo names above).

---

## 6. Remaining manual steps

1. Drop the remaining production product image pack into `images/products/` (228 already match; only 7 gaps, mostly junk).
2. Optionally fix typo filenames in DB or rename files: `amirali13.peg`, `t11webp`, `moelon.jpeg`.
3. Fill `list` values in admin for pods/salt/iqos/coil when color/nicotine/resistance options are known (empty list does **not** block add-to-cart).
4. Review default `stock=100` and adjust real inventory in admin.
5. Soft-delete or edit junk active coil (`asdfsd`) if undesired.
6. Local historical `sell` rows still reference pre-migration test product IDs — expected; production deploy should use a fresh order set / production dump of orders separately if needed.
7. Before Hostiran deploy: re-read `admin/migrations/README.md` checklist; never point local `includes/db.php` at production while developing.

---

## 7. Functionality verification (performed)

| Check | Result |
|-------|--------|
| `scripts/_schema_check.php` | OK |
| Product list APIs (`store_list_products`) all categories | OK — 219+ active listed |
| Product detail pages (pods/salt/juice/disposable) | HTTP 200, titles/brands/images/prices OK |
| Shop AJAX cards | HTTP 200 with legacy titles |
| Search (`نستی`) | Hits returned |
| Users / admin / sell / payment_transactions counts | Unchanged |
| UI redesign files | Untouched by this migration |

**Reusable tooling**

- Staging sanitize: `DataBase/amiracce_amirshop_sanitized.sql`
- Migrator: `scripts/migrate_legacy_products.php` (`--dry-run` supported)
- Rollback: restore `storage/backups/amiraccessori_pre_legacy_migrate_20261213_123318.sql`

---

## Compliance note

Work was done only against local XAMPP DB `amiraccessori`. Production was not modified. Schema bootstrap path remains the preferred way to ensure `stock` / payment columns exist on deploy.
