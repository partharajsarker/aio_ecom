# Laravel Multivendor E-Commerce Platform

A complete multivendor e-commerce marketplace built with Laravel 11 and Bootstrap 5. This platform allows multiple vendors to sell their products while providing a seamless shopping experience for customers.

## 🚀 Features

### Core Functionality
- **Multi-tenant marketplace** with customers, vendors, and admins
- **Product management** with categories, variants, and images
- **Shopping cart** and checkout system
- **Order management** with status tracking
- **Payment integration** (Stripe placeholder + manual)
- **Vendor dashboards** for product and order management
- **Admin panel** for platform oversight
- **Product approval workflow**
- **Search and filtering** with pagination
- **Reviews and ratings** system
- **Coupon system** with percentage and fixed discounts
- **Shipping methods** (flat rate, weight-based, table-based)
- **Inventory management**
- **Email notifications** (queued)
- **RESTful API** endpoints

### Technical Features
- **Laravel 11** backend with Eloquent ORM
- **Bootstrap 5** responsive frontend
- **MySQL** database with comprehensive schema
- **Queue system** for background jobs
- **File upload** with image management
- **Role-based access control**
- **Form validation** and security
- **Comprehensive test suite**
- **CI/CD pipeline** with GitHub Actions
- **Code quality tools** (Pint, PHPStan)

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL 8.0 or MariaDB
- Git

### PHP Extensions
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- GD or Imagick (for image processing)

## 🛠 Installation

### Quick Setup (Recommended)

1. **Clone the repository**
   ```bash
   git clone <repository-url> laravel-multivendor-shop
   cd laravel-multivendor-shop
   ```

2. **Run the setup script**
   ```bash
   chmod +x setup.sh
   ./setup.sh
   ```

3. **Create the database**
   ```bash
   mysql -u root -p < db_init.sql
   ```

4. **Configure environment**
   Edit `.env` file with your database credentials:
   ```env
   DB_DATABASE=multivendor_shop
   DB_USERNAME=mv_user
   DB_PASSWORD=ChangeMeStrongPassword!
   ```

5. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

### Manual Setup

1. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   php artisan storage:link
   ```

3. **Build assets**
   ```bash
   npm run build
   ```

4. **Database setup**
   ```bash
   php artisan queue:table
   php artisan migrate --seed
   ```

## 🗄 Database Configuration

### Create Database and User

Run the provided SQL script:

```sql
CREATE DATABASE multivendor_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mv_user'@'localhost' IDENTIFIED BY 'ChangeMeStrongPassword!';
GRANT ALL PRIVILEGES ON multivendor_shop.* TO 'mv_user'@'localhost';
FLUSH PRIVILEGES;
```

### Environment Variables

Key environment variables to configure:

```env
# Application
APP_NAME="Multivendor Shop"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=multivendor_shop
DB_USERNAME=mv_user
DB_PASSWORD=ChangeMeStrongPassword!

# Queue
QUEUE_CONNECTION=database

# Mail
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025

# Stripe (Optional)
STRIPE_KEY=pk_test_xxx
STRIPE_SECRET=sk_test_xxx
```

## 👥 Default Users

After running the seeders, you can log in with these accounts:

### Admin
- **Email:** admin@example.com
- **Password:** password
- **Access:** Full platform management

### Vendors
- **Email:** vendor1@example.com, vendor2@example.com, vendor3@example.com
- **Password:** password
- **Access:** Product and order management

### Customers
- **Email:** Various test customers created
- **Password:** password
- **Access:** Shopping and order tracking

## 🏗 Architecture

### Database Schema

Core tables:
- `users` - User accounts with role-based access
- `vendors` - Vendor profiles and store information
- `categories` - Product categories with hierarchy
- `products` - Product catalog with variants and images
- `orders` - Order management with items and payments
- `cart_items` - Shopping cart persistence
- `reviews` - Product reviews and ratings
- `coupons` - Discount system
- `shipping_methods` - Flexible shipping options

### Key Components

#### Models
- Eloquent models with relationships
- Attribute casting and accessors
- Model policies for authorization

#### Controllers
- Resource controllers for CRUD operations
- API controllers for mobile/frontend integration
- Specialized controllers for checkout and vendor management

#### Middleware
- Role-based access control
- Authentication guards
- Request validation

#### Services
- Payment processing abstraction
- Email notification handling
- File upload management

## 🔧 Development

### Running Tests

```bash
# Run all tests
vendor/bin/phpunit

# Run specific test suite
vendor/bin/phpunit --testsuite=Feature
vendor/bin/phpunit --testsuite=Unit

# Run with coverage
vendor/bin/phpunit --coverage-html coverage
```

### Code Quality

```bash
# Format code with Laravel Pint
composer require --dev laravel/pint
./vendor/bin/pint

# Static analysis with PHPStan
composer require --dev phpstan/phpstan
./vendor/bin/phpstan analyse --level=7 app
```

### Queue Workers

For background job processing:

```bash
# Start queue worker
php artisan queue:work

# Monitor failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

## 🚀 Deployment

### Production Checklist

1. **Environment Configuration**
   ```bash
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Optimize Application**
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Set Permissions**
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

4. **Configure Web Server**
   - Point document root to `public/` directory
   - Enable URL rewriting
   - Set up SSL certificate

5. **Queue Management**
   - Set up supervisor for queue workers
   - Configure cron jobs for scheduled tasks

### Optional Integrations

#### Stripe Payment Integration

1. Install Stripe SDK:
   ```bash
   composer require stripe/stripe-php
   ```

2. Configure environment:
   ```env
   STRIPE_KEY=pk_live_xxx
   STRIPE_SECRET=sk_live_xxx
   STRIPE_WEBHOOK_SECRET=whsec_xxx
   ```

#### AWS S3 File Storage

1. Install S3 driver:
   ```bash
   composer require league/flysystem-aws-s3-v3
   ```

2. Configure environment:
   ```env
   FILESYSTEM_DISK=s3
   AWS_ACCESS_KEY_ID=xxx
   AWS_SECRET_ACCESS_KEY=xxx
   AWS_DEFAULT_REGION=us-east-1
   AWS_BUCKET=your-bucket
   ```

## 🔗 API Documentation

### Public Endpoints

#### Products
- `GET /api/v1/products` - List products with filters
- `GET /api/v1/products/{id}` - Get product details
- `GET /api/v1/categories` - List categories

#### Cart
- `GET /api/cart/count` - Get cart item count

### Authentication

API endpoints use Laravel Sanctum for authentication. Include the authorization header:

```
Authorization: Bearer {token}
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

### Development Guidelines

- Follow PSR-12 coding standards
- Write comprehensive tests
- Update documentation
- Use meaningful commit messages

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

For support and questions:

1. Check the documentation
2. Search existing issues
3. Create a new issue with detailed information
4. Include error logs and environment details

## 🙏 Acknowledgments

- Laravel Framework
- Bootstrap CSS Framework
- All open-source contributors

---

**Happy coding! 🎉**