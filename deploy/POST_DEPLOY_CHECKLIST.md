# Post-deployment verification checklist

- [ ] Homepage loads (HTTP 200, products visible).
- [ ] `login.php` loads (no broken CSS — `./swiper/swiper.css`).
- [ ] Shop category page opens (`shop.php?type=...`).
- [ ] Product detail page opens for a real product ID.
- [ ] User login flow: phone → OTP (simulated hint in dev) → dashboard.
- [ ] Cart: add product, update quantity, view `shopping-cart.php`.
- [ ] Checkout (logged in): address + shipping → creates pending order.
- [ ] Payment simulated path completes (driver `simulated` in `.env`).
- [ ] Admin login at `/admin/`.
- [ ] Admin: product list, edit one product, orders list.
- [ ] Optional: `php scripts/_db_verify.php` on server — all required tables OK.
- [ ] `.env` not accessible via browser (should be denied by `.htaccess`).