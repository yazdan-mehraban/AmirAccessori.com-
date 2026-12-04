# AmirAccessori – Technical Audit Report

**Date:** 2026-03-02  
**Environment:** Local XAMPP (`amiraccessori` DB)  
**Deployment guide used:** `admin/migrations/README.md` (mandatory pre-deploy checklist + schema rules). Root `README.md` / `AmirAccessori.com-/README.md` are portfolio blurbs only.

---

## 1. Architecture summary

| Layer | Location | Notes |
|-------|----------|-------|
| Storefront pages | Root `*.php` | Mix of bootstrap-wired pages and legacy stubs |
| Shared store logic | `includes/*` | Bootstrap loads db → helpers → categories → csrf → auth → products → cart → orders |
| Admin panel | `admin/*` | Session + CSRF; category-as-table product model preserved |
| Front JS | `scripts/app.js`, page-inline scripts | Duplicate qty handlers; dead mobile-cart hooks |
| Schema evolve | `store_ensure_schema()` + `admin/migrations/002_*.sql` | Additive `stock` / order / cart `choice` columns |

Products live in **eight tables** (`pods_products`, `vape_products`, …) referenced by cart/orders via `miz` + `product_id`. This design is intentional and must be preserved.

---

## 2. Feature inventory & status

| Feature | Status | Evidence |
|---------|--------|----------|
| Shop / filters / search | Works | `shop.php`, `ajaxShopCard.php`, `ajax.php` search |
| Product detail + options | Works (qty UI broken) | `product-details.php`, `product_options.php` |
| Add to cart | Works | `sell.php` merges product+choice |
| Cart qty +/- | **Broken** | Duplicate JS listeners → +2 on product page |
| Header mini-cart | Works (stale qty race) | Absolute SET via GET `ajax.php` |
| Full cart page | Works | `shopping-cart.php` + `ajaxShopCard.php` |
| Mobile drawer cart | Missing / dead | `.open-mobile-cart` / `.mobile-cart` absent; mobile uses cart page |
| Checkout + address | Works | `checkout.php` + CSRF + transactions |
| Payment | Incomplete | Self-confirm marks paid; copy says pending; no gateway adapter |
| Failed payment | Stub | Static mock bank UI |
| Signup | Works (insecure) | 5-digit `pass` shown on screen (“until SMS”) |
| Login / OTP | Incomplete / broken UX | No SMS; wrong code → blank page |
| Dashboard orders/account/favorites | Partial | Real orders; wallet/messages stubs; address list-only |
| Admin products CRUD | Mostly works | Success flash even if `mysqli` execute fails |
| Admin bulk prices | Works (hardened) | Explicit selection required |
| Admin orders | Partial | Status updates exist in helpers; UI needs verification |
| Password reset | Stub | Template only |

---

## 3. Critical bugs & root causes

1. **Product page quantity jumps by 2**  
   - `scripts/app.js` binds all `.increment`/`.decrement`  
   - `product-details.php` binds the same again (+ dead `increase()`/`decrease()`)  
   - Root: duplicate client handlers, not server double-write.

2. **Cart qty API is absolute SET with baked-in qty in onclick**  
   - Rapid clicks / stale HTML → under-increment or races  
   - Mutations via GET without CSRF.

3. **Payment UX vs DB mismatch**  
   - `payment.php` POST → `store_confirm_order()` sets `پرداخت شده`  
   - Page copy / `successful-payment.php` still describe pending bank confirmation  
   - No simulated gateway adapter (success/fail/cancel).

4. **Wrong OTP blank page**  
   - `confirm-code.php`: failed login with full POST hits neither success nor error branch.

5. **Product create false success**  
   - `admin/product-actions.php` does not check `mysqli_stmt_execute` / `prepare` failure before success flash.

6. **Cookie-based auth bootstrap**  
   - `store_bootstrap_auth` trusts forgeable `id` + `phonenumber` cookies.

7. **Permanent 5-digit password as “OTP”**  
   - Bruteforceable; SMS never wired; signup displays code.

---

## 4. Database / backend

- Local schema already has `stock`, `order_code`, `unit_price`, `line_total`, `shipping_cost`, `choice` on relevant tables.
- Order create/confirm use transactions; pending lines wiped per user before recreate (duplicate-order mitigation).
- No stock reservation between pending → paid.
- `db.php` credentials hardcoded for XAMPP (must never point at production from dev — see migrations README).
- `store_ensure_schema` auto-ALTERs on request (ops risk; preferred over manual live ALTER per deploy guide).

---

## 5. Frontend / JS

- Duplicate qty handlers on product detail.
- Dead mobile cart drawer listeners in `app.js`.
- Multiple `sendToServer` definitions (`header.php`, `shopping-cart.php`).
- `searchAjax.js` unused (search inlined).

---

## 6. Admin panel

- Redesign report (`admin/REDESIGN_REPORT.md`) still accurate on structure.
- Product form/upload/CSRF/session gates in place.
- Gaps: execute-error handling on create/update; plaintext admin passwords (historical); contact inbox N/A.

---

## 7. Security & validation

| Issue | Severity |
|-------|----------|
| Cart/favorites/sell via GET without CSRF | High |
| Cookie auth bootstrap | High |
| Plaintext 5-digit customer `pass` | High |
| Customer can self-mark order paid | Medium (until simulated gateway) |
| Admin passwords plaintext | Medium (historical) |
| Search query not always URL-encoded | Low |
| Hardcoded DB credentials | Deploy risk |

Server-side price recalculation in cart/orders is already correct (`store_cart_totals` / order insert).

---

## 8. Architectural problems

- Duplicated category maps (admin vs store; local switches in pages).
- Two cart HTML renderers (mini vs full) with parallel update paths.
- No payment/SMS service boundary — gateway concerns mixed into page scripts.
- Stub pages still in URL surface (reset-password, failed-payment mock, messages).
- No centralized request error / JSON API convention for AJAX.

---

## 9. Deployment guide compliance (mandatory)

From `admin/migrations/README.md`:

1. Local DB only — never aim `includes/db.php` / `admin/includes/db.php` at production while developing.  
2. Import production dump locally when realistic data needed.  
3. Run `scripts/_schema_check.php` (or migrations 001+002); confirm ecommerce columns.  
4. Confirm `images/products/` assets.  
5. Smoke-test storefront + admin.  
6. PHP lint before Hostiran upload.  
7. Prefer schema via PHP bootstrap on first request over risky manual live ALTERs without backup.

**This refactor will follow these rules; all DB work stays local.**

---

## 10. Recommended refactoring strategy (execution order)

1. **Service adapters:** `includes/services/PaymentGateway.php`, `SmsService.php` (simulators + interfaces).  
2. **Cart reconstruction:** single qty controller (relative ±1), CSRF/POST AJAX, remove duplicate JS, sync header + cart page.  
3. **Checkout/payment:** pending → simulated pay (success/fail) → verify → confirm; never trust success URL alone.  
4. **Accounts/SMS:** simulated OTP log; fix blank error branch; stop cookie-only auth bootstrap.  
5. **Products/admin:** check statement errors; surface failures; verify stock field end-to-end.  
6. **Security sweep:** CSRF on mutations; escape consistency; upload already validated.  
7. **E2E tests:** extend `scripts/_flow_test.php` / `_smoke_test.php`; document results.

Preserve visual identity and category-as-table schema. No Laravel.
