# Prestamos Light - Loan Management System

A Laravel-based loan management system with Spanish localization, built for managing loans, clients, and administrative operations.

## 📋 Table of Contents

- [System Requirements](#system-requirements)
- [Local Development Setup](#local-development-setup)
- [Deployment](#deployment)
- [Environment Configuration](#environment-configuration)
- [Available Commands](#available-commands)
- [Project Structure](#project-structure)
- [Testing](#testing)
- [Troubleshooting](#troubleshooting)

---

## 🔧 System Requirements

- **PHP:** >= 8.2
- **Composer:** Latest version
- **Node.js:** >= 16.x
- **NPM:** >= 8.x
- **MySQL:** >= 5.7 or MariaDB >= 10.3
- **Web Server:** Apache/Nginx (with mod_rewrite enabled)

---

## 🚀 Local Development Setup

### 1. Clone the Repository

```bash
git clone https://github.com/HenryAguilarGT/Priestamos-Light.git
cd prestamos
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Configure Environment

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

Edit your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prestamos
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations and Seeders

```bash
# Run database migrations
php artisan migrate

# Seed the database with admin user
php artisan db:seed --class=AdminUserSeeder
```

### 6. Build Frontend Assets

```bash
# For development (with hot reload)
npm run dev

# For production
npm run build
```

### 7. Start Development Server

#### Option A: Using Composer Script (Recommended)

```bash
composer run dev
```

This will start three concurrent services:
- Laravel development server (port 8000)
- Queue worker
- Vite development server (with hot reload)

#### Option B: Manual Start

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start queue worker
php artisan queue:listen --tries=1

# Terminal 3: Start Vite dev server
npm run dev
```

### 8. Access the Application

- **Frontend:** http://localhost:8000
- **Login:** http://localhost:8000/login
- **Admin Dashboard:** http://localhost:8000/admin

**Default Admin Credentials:**
- Email: `admin@prestamos.local`
- Password: `admin123`

> ⚠️ **IMPORTANT:** Change the admin password immediately after first login!

---

## 📦 Deployment

For detailed deployment instructions, see [DEPLOYMENT.md](DEPLOYMENT.md).

### Quick Deployment to cPanel

1. **Setup Git in cPanel:**
   - Clone URL: `https://github.com/HenryAguilarGT/Priestamos-Light.git`
   - Repository Path: `/home/gtwebops/repositories/prestamos`
   - Deployment Path: `/home/gtwebops/public_html/prestamos`

2. **Configure Environment:**
   ```bash
   cd /home/gtwebops/public_html/prestamos
   cp .env.example .env
   nano .env
   ```

3. **Update `.env` for Production:**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=http://prestamos.gtwebops.com
   DB_DATABASE=gtwebops_prestamos
   DB_USERNAME=gtwebops_dbuser
   DB_PASSWORD=your_secure_password
   ```

4. **Run Setup Commands:**
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --class=AdminUserSeeder --force
   chmod -R 755 storage bootstrap/cache
   ```

5. **Optimize for Production:**
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer dump-autoload --optimize
   ```

### Automated Deployment with cPanel

The `.cpanel.yml` file automatically handles deployment when you push to GitHub:

1. Push changes to GitHub repository
2. In cPanel, go to **Git Version Control**
3. Click **Manage** → **Pull or Deploy** → **Deploy HEAD Commit**

The following tasks run automatically:
- Copy files to deployment path
- Install Composer dependencies
- Clear all caches
- Rebuild caches for production
- Set proper permissions

---

## ⚙️ Environment Configuration

### Key Environment Variables

```env
# Application
APP_NAME=Prestamos
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Localization
APP_LOCALE=es
APP_FALLBACK_LOCALE=es

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prestamos
DB_USERNAME=root
DB_PASSWORD=

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@prestamos.local
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 📝 Available Commands

### Composer Scripts

```bash
# Full setup (installs dependencies, generates key, migrates database, builds assets)
composer run setup

# Start development server with queue worker and Vite
composer run dev

# Run tests
composer run test
```

### NPM Scripts

```bash
# Start Vite development server with hot reload
npm run dev

# Build production assets
npm run build
```

### Artisan Commands

```bash
# Database
php artisan migrate              # Run migrations
php artisan migrate:fresh        # Drop all tables and re-run migrations
php artisan migrate:rollback     # Rollback last migration
php artisan db:seed              # Run database seeders

# Cache Management
php artisan cache:clear          # Clear application cache
php artisan config:clear         # Clear configuration cache
php artisan route:clear          # Clear route cache
php artisan view:clear           # Clear compiled views

# Production Optimization
php artisan config:cache         # Cache configuration
php artisan route:cache          # Cache routes
php artisan view:cache           # Compile and cache views

# Queue Management
php artisan queue:listen         # Listen for queued jobs
php artisan queue:work           # Process queued jobs once

# Maintenance Mode
php artisan down                 # Put application in maintenance mode
php artisan up                   # Bring application out of maintenance mode
```

---

## 📁 Project Structure

```
prestamos/
├── app/                    # Application logic
│   ├── Http/
│   │   ├── Controllers/   # Request handlers
│   │   └── Middleware/    # HTTP middleware
│   ├── Models/            # Eloquent models
│   └── helpers.php        # Helper functions
├── config/                # Configuration files
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/          # Database seeders
├── lang/                  # Localization files
│   └── es/               # Spanish translations
├── public/               # Public assets
├── resources/
│   ├── css/             # CSS source files
│   ├── js/              # JavaScript source files
│   └── views/           # Blade templates
├── routes/              # Application routes
├── storage/             # Generated files
├── tests/               # Test files
├── .env.example         # Environment template
├── composer.json        # PHP dependencies
├── package.json         # Node.js dependencies
├── vite.config.js       # Vite configuration
└── .cpanel.yml          # cPanel deployment config
```

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run tests with coverage
php artisan test --coverage

# Run specific test file
php artisan test tests/Feature/ExampleTest.php

# Run tests in parallel
php artisan test --parallel
```

---

## 🆘 Troubleshooting

### 500 Internal Server Error

```bash
php artisan config:clear
php artisan cache:clear
chmod -R 755 storage bootstrap/cache
```

### Storage/Permission Issues

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R www-data:www-data storage  # On Linux/Unix
```

### Routes Not Working

```bash
php artisan route:clear
php artisan config:cache
```

### Database Connection Error

- Verify `.env` database credentials
- Ensure database exists
- Check database user has proper permissions
- Test connection: `php artisan tinker` then `DB::connection()->getPdo();`

### Assets Not Loading in Production

```bash
npm run build
php artisan config:cache
```

### Queue Jobs Not Processing

```bash
# Check queue connection in .env
QUEUE_CONNECTION=database

# Restart queue worker
php artisan queue:restart
php artisan queue:listen --tries=1
```

### View/Styling Issues

```bash
php artisan view:clear
npm run build
php artisan config:cache
```

---

## 📄 License

This project is proprietary software. All rights reserved.

---

## 🤝 Support

For issues, questions, or contributions, please contact the development team or create an issue in the repository.

---

**Built with Laravel 12 + Vite + TailwindCSS**
