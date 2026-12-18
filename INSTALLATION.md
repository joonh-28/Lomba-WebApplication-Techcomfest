# Court Order - Food Court Ordering System
## Installation Guide

### Requirements
- PHP >= 8.2
- Composer
- MySQL or PostgreSQL
- Node.js & NPM (for asset compilation)

### Installation Steps

#### 1. Clone & Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

#### 2. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 3. Database Configuration
Edit `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodcourt_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database:
```bash
# MySQL
mysql -u root -p
CREATE DATABASE foodcourt_app;
exit;
```

#### 4. Run Migrations & Seeders
```bash
# Run migrations
php artisan migrate

# Seed demo data
php artisan db:seed
```

#### 5. Storage Link
```bash
# Create storage symlink for file uploads
php artisan storage:link
```

#### 6. Build Assets
```bash
# Build Vite assets
npm run build

# Or for development with hot reload
npm run dev
```

#### 7. Start Development Server
```bash
# Start Laravel server
php artisan serve
```

Visit: http://localhost:8000

---

## Demo Login Credentials

### Superadmin
- Email: `admin@courtorder.com`
- Password: `password`
- Access: Manage all food courts and owners

### Food Court Owners
**Jakarta:**
- Email: `owner.jakarta@courtorder.com`
- Password: `password`

**Jogja:**
- Email: `owner.jogja@courtorder.com`
- Password: `password`

### Merchants
**KFC (Jakarta):**
- Email: `kfc@courtorder.com`
- Password: `password`

**Truffle Belly (Jakarta):**
- Email: `truffle@courtorder.com`
- Password: `password`

**Padang Sederhana (Jakarta):**
- Email: `padang@courtorder.com`
- Password: `password`

**Bakso President (Jogja):**
- Email: `bakso@courtorder.com`
- Password: `password`

**Sate Klathak (Jogja):**
- Email: `sate@courtorder.com`
- Password: `password`

---

## Features

### For Customers
1. **Landing Page** - Browse available food courts with banner carousel
2. **Food Court Selection** - View all merchants in selected food court
3. **Menu Browsing** - See menu items sorted by bestsellers
4. **Shopping Cart** - Add items from multiple merchants (stored in localStorage)
5. **Checkout** - Enter customer details and place order
6. **Order Tracking** - Track order status per merchant in real-time

### For Merchants
1. **Dashboard** - View today's orders and revenue
2. **Order Management** - Accept, process, and complete orders
3. **Menu Management** - CRUD operations for menu items
4. **Upload Images** - Add menu item photos
5. **Bestseller Tag** - Mark popular items

### For Food Court Owners
1. **Dashboard** - Overview of merchants and revenue
2. **Merchant Management** - Register and manage merchants
3. **Banner Upload** - Upload food court banner for landing page
4. **Food Court Settings** - Edit name, location, and details

### For Superadmin
1. **Dashboard** - System-wide statistics
2. **Food Court Management** - CRUD operations for food courts
3. **Owner Registration** - Create food court owner accounts

---

## Color Palette
- Primary: `#006989`
- Secondary: `#01A7C2`
- Tertiary: `#A3BAC3`
- Light: `#EAEBED`

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── CustomerController.php
│   │   ├── MerchantController.php
│   │   ├── OwnerController.php
│   │   └── SuperadminController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── Foodcourt.php
│   ├── Merchant.php
│   ├── MenuItem.php
│   ├── Order.php
│   └── OrderItem.php
database/
├── migrations/
│   ├── 2026_12_04_074830_create_foodcourts_table.php
│   ├── 2026_12_04_074836_create_merchants_table.php
│   ├── 2026_12_04_074841_create_menu_items_table.php
│   ├── 2026_12_04_074846_create_orders_table.php
│   ├── 2026_12_04_074853_create_order_items_table.php
│   └── 2026_12_04_074913_add_role_to_users_table.php
└── seeders/
    └── DatabaseSeeder.php
resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php
    │   └── dashboard.blade.php
    ├── auth/
    │   └── login.blade.php
    ├── customer/
    │   ├── index.blade.php
    │   ├── foodcourt.blade.php
    │   ├── merchant.blade.php
    │   ├── checkout.blade.php
    │   └── track-order.blade.php
    ├── merchant/
    │   ├── dashboard.blade.php
    │   ├── orders.blade.php
    │   └── menu/
    │       ├── index.blade.php
    │       ├── create.blade.php
    │       └── edit.blade.php
    ├── owner/
    │   ├── dashboard.blade.php
    │   ├── foodcourt/
    │   │   └── edit.blade.php
    │   └── merchants/
    │       ├── index.blade.php
    │       ├── create.blade.php
    │       └── edit.blade.php
    └── superadmin/
        ├── dashboard.blade.php
        └── foodcourts/
            ├── index.blade.php
            ├── create.blade.php
            └── edit.blade.php
```

---

## Troubleshooting

### Database Connection Error
Make sure MySQL/PostgreSQL is running and credentials in `.env` are correct.

### Storage Permission Error
```bash
chmod -R 775 storage bootstrap/cache
```

### Assets Not Loading
```bash
npm run build
php artisan storage:link
```

### SQLite Driver Not Found (Windows)
Enable SQLite extension in `php.ini`:
```ini
extension=sqlite3
extension=pdo_sqlite
```

Or use MySQL/PostgreSQL instead.

---

## Support
For issues or questions, please check the code documentation or contact the development team.
