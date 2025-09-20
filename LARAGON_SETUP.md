# Laragon MySQL Setup Guide for Multivendor E-Commerce

## Prerequisites
✅ Laragon installed and running
✅ PHP 8.2+ enabled in Laragon
✅ MySQL service active in Laragon

## Step-by-Step Setup

### 1. Database Setup
1. **Open phpMyAdmin**: `http://localhost/phpmyadmin`
2. **Login**: Username: `root`, Password: (leave empty for default Laragon)
3. **Create Database**: 
   - Click "SQL" tab
   - Copy and paste content from `laragon_db_setup.sql`
   - Click "Go" to execute

### 2. Environment Configuration
✅ **COMPLETED**: `.env` file created with Laragon MySQL settings:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multivendor_shop
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Dependencies
Run these commands in your terminal:
```bash
cd "c:\Users\Partha Raj Sarker\Herd\aio_ecom"
composer install
npm install
```

### 4. Database Migration & Seeding
```bash
php artisan migrate --seed
```

### 5. Build Frontend Assets
```bash
npm run build
```

### 6. Create Storage Link
```bash
php artisan storage:link
```

### 7. Start Development Server
```bash
php artisan serve
```

## Project Features Overview

### 🏪 **Multivendor Marketplace**
- **Roles**: Admin, Vendor, Customer
- **Authentication**: Laravel Breeze with role-based middleware
- **Vendor Management**: Individual vendor stores and dashboards

### 🛍️ **E-Commerce Features**
- Product catalog with categories and variants
- Shopping cart and checkout system
- Order management and tracking
- Payment integration (Stripe ready)
- Review and rating system
- Coupon and discount system
- Multiple shipping methods

### 🗄️ **Database Schema** (15 Tables)
- `users` - User accounts with roles
- `vendors` - Vendor store information
- `categories` - Product categories
- `products` - Product catalog
- `product_images` - Product image gallery
- `product_variants` - Product variations
- `carts` & `cart_items` - Shopping cart
- `orders` & `order_items` - Order management
- `payments` - Payment tracking
- `coupons` - Discount system
- `shipping_methods` - Shipping options
- `reviews` - Product reviews

### 👥 **Default Users** (After Seeding)
**Admin**: 
- Email: `admin@example.com`
- Password: `password`

**Vendors**: 
- Email: `vendor1@example.com`, `vendor2@example.com`, `vendor3@example.com`
- Password: `password`

**Customers**: Various test customers created

### 🔧 **Development Tools**
- **Queue System**: Database-based for background jobs
- **Testing**: PHPUnit/Pest test suite
- **Code Quality**: Laravel Pint for formatting
- **API**: RESTful endpoints for mobile/frontend integration

## Troubleshooting

### Common Issues:
1. **Database Connection Error**: 
   - Ensure MySQL is running in Laragon
   - Check database name exists: `multivendor_shop`

2. **Permission Issues**:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

3. **Frontend Issues**:
   ```bash
   npm run dev
   ```

## Next Steps
1. Execute the database setup SQL
2. Run the installation commands
3. Access your application at `http://localhost:8000`
4. Login with default admin credentials
5. Start customizing your multivendor marketplace!

## Project Structure
```
app/
├── Http/Controllers/
│   ├── Admin/          # Admin panel controllers
│   ├── Vendor/         # Vendor dashboard controllers
│   ├── Auth/           # Authentication controllers
│   └── Api/            # API endpoints
├── Models/             # Eloquent models
├── Policies/           # Authorization policies
└── Services/           # Business logic services

resources/views/        # Blade templates
routes/                 # Route definitions
database/
├── migrations/         # Database schema
└── seeders/           # Sample data
```

Happy coding! 🎉