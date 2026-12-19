# SimOra — Multi-Vendor E-Commerce Marketplace

SimOra is a PHP marketplace demo with a database-driven storefront, customer and seller accounts, and an admin dashboard. It uses PHP, PDO, MySQL/MariaDB, Bootstrap, and Chart.js.

## Features

### Storefront
- Browse products and categories loaded from the database.
- Search and filter by category, price, stock, and sort order.
- View product details, ratings, related products, and seller information.
- Add products to a persistent cart, apply coupons, and place multi-seller orders.

### Customer account
- Manage profile and delivery addresses.
- Review orders, cancel eligible orders, and maintain a wishlist.

### Seller dashboard
- Create and manage products, including image uploads and stock.
- Review and fulfill seller orders.
- View earnings, request payouts, and export sales.
- New seller applications remain pending until an administrator approves them.

### Admin dashboard
- View marketplace metrics, recent orders, seller approvals, and a six-month sales/order chart populated from real order records.
- Search and filter the product catalog, update product visibility/status, feature products, and spot low stock.
- Manage sellers, users, categories, orders, payouts, coupons, and marketplace settings.

## Requirements

- PHP 8.1+ with PDO MySQL and Fileinfo extensions.
- MySQL 8+ or MariaDB 10.4+.
- A web server with the project `public/` directory as its document root.

## Local setup (XAMPP on Windows)

1. Start **MySQL** from XAMPP Control Panel.
2. From the repository root, copy `.env.example` to `.env`. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` to match your local database. The defaults use `vendora_db` and the XAMPP `root` account with an empty password.
3. Import the schema and demo data:

   ```powershell
   Get-Content database\database.sql -Raw | C:\xampp\mysql\bin\mysql.exe -u root
   ```

4. Apply migrations:

   ```powershell
   C:\xampp\php\php.exe scripts\migrate.php
   ```

5. Start the PHP development server from the repository root:

   ```powershell
   C:\xampp\php\php.exe -S localhost:8000 -t public
   ```

6. Visit <http://localhost:8000>. Stop the development server with `Ctrl+C`.

For a standard PHP installation, the equivalent commands are `php scripts/migrate.php` and `php -S localhost:8000 -t public`.

## Add demo products

Seed the catalog up to 1,000 products (or pass a different target count, up to 10,000):

```powershell
C:\xampp\php\php.exe scripts\seed-products.php
C:\xampp\php\php.exe scripts\seed-products.php 2500
```

The seeder adds only the products needed to reach the target and can be run again safely. It uses the approved demo seller and local database; product photos use remote Unsplash image URLs.

`scripts\setup.php` is a larger optional setup that also attempts imports from external product APIs and seeds a 10,000-product demo catalog.

## Demo accounts

Password for the seeded accounts: `Password@123`

- Admin: `admin@simora.com`
- Approved sellers: `elena@simora.com`, `marcus@simora.com`
- Pending seller: `aria@simora.com`
- Customer: `customer@simora.com`

## Project layout

- `public/` — front controller, static assets, and uploaded files.
- `app/controllers/` — request handling for storefront, accounts, seller, and admin.
- `app/models/` and `app/services/` — database-backed domain and catalog logic.
- `app/config/` — environment and PDO configuration.
- `views/frontend/` — storefront pages.
- `views/customer/`, `views/seller/`, `views/admin/` — role-specific dashboard pages.
- `database/database.sql` — initial schema and demo data.
- `database/migrations/` — incremental database updates.
- `scripts/` — setup, migration, and catalog seeding commands.

## Security and deployment notes

The application uses prepared PDO statements, password hashing, CSRF validation for state-changing forms, role checks, and MIME validation for uploads. The PHP built-in server is for local development only. Before deploying publicly, configure a production web server, HTTPS, secure database credentials, backups, and production error handling.
