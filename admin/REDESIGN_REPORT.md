# AmirAccessori Admin Panel — Redesign Report

## 1. Original architecture summary

- Custom PHP + MySQL (mysqli), no Laravel/framework migration.
- Public storefront and admin share DB `amiraccessori`.
- Products are stored in **eight category tables** (`pods_products`, `vape_products`, `iqos_products`, `salt_products`, `juice_products`, `coil_products`, `podmod_products`, `podekbar_products`). Cart/orders reference them via polymorphic `miz` + `product_id`.
- Old admin: 8 flat PHP files, Bootstrap 5, dark theme, cookie auth without page guards, GET-based product mutations, manual filename image workflow.
- Brand identity (public site): Dana + Morabba fonts, blue accent (`#2563eb` / Tailwind `blue-500/600`), “AmirAccessori / PodSystem Store”.

## 2. Redesigned admin pages

| Page | URL | Purpose |
|------|-----|---------|
| Login | `admin/index.php` | Session + CSRF sign-in (English, LTR) |
| Dashboard | `admin/home.php` | Live stats, category counts, recent orders/products, shortcuts |
| Products | `admin/products.php` | Unified catalog with category/brand/search filters |
| Product form | `admin/product-form.php` | Sectioned create/edit with drag-drop images |
| Product actions | `admin/product-actions.php` | POST handlers (create/update/soft-delete) |
| Bulk Price Manager | `admin/bulk-prices.php` | Filter, preview, confirm, transactional updates |
| Orders | `admin/sell.php` | Order line items + address details (preserved URL) |
| Media | `admin/uploads.php` | Drag-drop upload + image library browser |
| Customers | `admin/customers.php` | Admins + customers (passwords hidden) |
| AJAX upload | `admin/ajax-upload.php` | Validated image upload API |
| Logout | `admin/logout.php` | Clears session + legacy cookies |

Shared layout/CSS/JS: `admin/includes/*`, `admin/assets/css/admin.css`, `admin/assets/js/admin.js`.

## 3. Preserved existing features

- All eight product category tables and columns (`title`, `brand`, `model`, `wat`, `makhzan`, `list`, `price`, `%`, `image`, `image2`, `del`).
- Soft delete (`del = 1`) — no hard deletes.
- Optional `list` options for pods / IQOS / salt / coil.
- Order viewing from `sell` + `users` + `address`.
- Admin and customer listing.
- Image storage path `images/products/` and filename references.
- Storefront compatibility (`miz` table names unchanged).
- Legacy login endpoint `ajax.php` still returns `1`/`0` (uses prepared statements).

## 4. Newly implemented features

- Full English LTR responsive admin shell with sidebar navigation.
- Brand-aligned design system (Morabba/Dana, blue accents).
- Real dashboard metrics (no fake stats).
- Simplified product forms with sections, validation, unsaved-change guard.
- Drag-and-drop / click image upload with preview, progress, type/size checks.
- Unified product list (fixes juice edit targeting wrong table).
- **Bulk Price Manager** (percent/fixed up/down, preview, confirm, transactions, audit log).
- Session authentication enforced on all admin pages.
- CSRF tokens on state-changing POSTs.
- Prepared statements for admin mutations.
- Customer passwords no longer displayed.
- `price_audit_log` table + migration script.

## 5. Backend changes

- Introduced `admin/includes/` bootstrap (DB, categories registry, helpers, CSRF, auth, layout).
- Product CRUD centralized in `product-actions.php`.
- Category metadata driven by `categories.php` (labels/list flags) — still maps to existing tables.
- Upload validation: MIME whitelist, 5MB limit, sanitized unique filenames.
- Auth: PHP session primary; legacy cookies still set for compatibility.

## 6. Database changes

- **No product tables dropped or merged.**
- Added only:

```sql
price_audit_log
```

See `admin/migrations/001_price_audit_log.sql`.

## 7. SQL migration scripts

- `admin/migrations/001_price_audit_log.sql`
- `admin/migrations/README.md`

## 8. Old-to-new database mapping

| Old | New | Notes |
|-----|-----|-------|
| `*_products` (8 tables) | Unchanged | Same names/columns |
| `admin`, `users`, `sell`, `address`, `sabad`, `favorite` | Unchanged | |
| — | `price_audit_log` | New audit table only |
| Image filenames in `image`/`image2` | Same | Still relative to `images/products/` |

No data transform required for products.

## 9. Importing hosted DB into local/redesigned schema

1. Export production DB (mysqldump / phpMyAdmin) — do this on the host.
2. Import into local MySQL database `amiraccessori`.
3. Run `001_price_audit_log.sql` locally.
4. Copy product image files into `images/products/` if missing locally.
5. Keep `admin/includes/db.php` and `test.php` pointed at **local** credentials only.
6. Log into `/admin/` and verify product counts match the dump.

Duplicate import avoidance: use a fresh local DB or restore over a known snapshot; the redesign does not auto-reimport products.

## 10. Testing report

| Area | Result |
|------|--------|
| PHP syntax (all new admin pages) | Pass |
| Migration `price_audit_log` | Applied locally |
| Product counts helper | Pass (15 active locally) |
| Login (`admin_attempt_login`) | Pass |
| Create / update / soft-delete / audit insert | Pass (juice_products test row) |
| Bulk price calculation (10% of 1000 → 1100) | Pass |
| Auth gate on `home.php` without session | Redirect expected |
| UI pages in browser | Manual check recommended at `/amiraccessori.com/admin/` |
| Storefront product display | Unchanged schema — should continue working; spot-check shop pages after deploy |
| Order status editing | Not implemented (was not in old admin) |
| Contact message inbox | Still N/A (storefront does not persist contacts) |

## 11. Remaining limitations / known issues

- Admin passwords remain plaintext in DB (historical); login compare is hardened with prepared statements + `hash_equals`, but a future password-hash migration is recommended.
- No inventory/stock field exists in schema — dashboard cannot show true stock levels.
- No `updated_at` on products — “recent products” uses highest IDs as a proxy.
- Order status (`vazeyat`) is view-only (same as before).
- Categories remain hard-coded table names (required by storefront `miz` design); brands are dynamic from data.
- Merging all products into one table was intentionally **not** done to avoid breaking cart/orders/favorites.
