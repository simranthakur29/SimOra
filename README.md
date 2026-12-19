# SimOra — Premium Multi-Vendor E-Commerce Marketplace

 Running Command C:\xampp\php\php.exe -S localhost:8000 -t public

A production-style multi-vendor e-commerce marketplace built with **Core PHP 8.2+**, **PDO / MySQL 8+**, **Bootstrap 5**, **Chart.js**, and **SweetAlert2**.

## Features
- **SimOra Storefront**: Deep violet category sidebar, soft lavender editorial hero, responsive product grid, search, price/category/sort filters, wishlist, and persistent shopping bag.
- **Multi-Vendor Checkout**: Single checkout splits into parent `orders` and per-seller `seller_orders` with automatic commission calculation.
- **Role-Based Dashboards**:
  - **Customer**: Order history, order cancellation, wishlist, profile management.
  - **Seller**: Store approval workflow, product CRUD with image upload, order fulfillment, earnings & payout requests, CSV export.
  - **Super Admin**: Seller approvals/suspensions, user management, categories, orders, payouts, coupons, platform settings, CSV export.
- **Security**: `password_hash()` (BCRYPT), PDO prepared statements, CSRF tokens on all POST/AJAX routes, login rate limiting, `httponly` session cookies, and upload MIME validation.

## Installation
1. Copy `.env.example` to `.env` and configure your MySQL credentials.
2. Import `database/database.sql` into MySQL/MariaDB (creates `vendora_db` with 29 tables and 30 seeded products).
3. Start the PHP development server from `public/`:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Open `http://localhost:8000` in your browser.

## Demo Accounts (Password: `Password@123`)
- **Super Admin**: `admin@simora.com`
- **Approved Seller**: `elena@simora.com` / `marcus@simora.com`
- **Pending Seller**: `aria@simora.com`
- **Customer**: `customer@simora.com`
