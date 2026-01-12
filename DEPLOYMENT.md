# Deployment Guide - cPanel Git

## 🚀 Deploying to http://prestamos.gtwebops.com

### Step 1: Setup Subdomain in cPanel
1. Login to cPanel
2. Go to **Subdomains**
3. Create subdomain: `prestamos`
4. Document Root: `/public_html/prestamos/public`

### Step 2: Setup Git Deployment
1. Go to **Git Version Control** in cPanel
2. Click **Create**
3. Fill in:
   - **Clone URL:** `https://github.com/HenryAguilarGT/Priestamos-Light.git`
   - **Repository Path:** `/home/gtwebops/repositories/prestamos`
   - **Repository Name:** `prestamos`
4. Click **Create**

### Step 3: Configure Deployment
1. After clone completes, click **Manage** on the repository
2. Set **Deployment Path:** `/home/gtwebops/public_html/prestamos`
3. Click **Update** to deploy code

### Step 4: Configure Environment
```bash
# SSH into your server or use Terminal in cPanel
cd /home/gtwebops/public_html/prestamos

# Copy and edit .env file
cp .env.example .env
nano .env
```

**Update these values in `.env`:**
```env
APP_URL=http://prestamos.gtwebops.com

# Localization & Translation
APP_LOCALE=es
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=es_ES

# Currency Configuration (Quetzales)
CURRENCY_SYMBOL=Q
CURRENCY_POSITION=before
CURRENCY_DECIMALS=2

# Database Configuration
DB_DATABASE=gtwebops_prestamos
DB_USERNAME=gtwebops_dbuser
DB_PASSWORD=your_secure_password
```

### Step 5: Generate App Key & Migrate
```bash
cd /home/gtwebops/public_html/prestamos
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=AdminUserSeeder --force
```

### Step 6: Set Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Step 7: Optimize for Production
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer dump-autoload --optimize
```

---

## 🔄 Future Updates

When you push changes to GitHub:

1. Go to cPanel → **Git Version Control**
2. Click **Manage** on prestamos repository
3. Click **Pull or Deploy** → **Deploy HEAD Commit**
4. The `.cpanel.yml` file will automatically run deployment tasks

---

## 📝 Post-Deployment Checklist

- [ ] Subdomain accessible: http://prestamos.gtwebops.com
- [ ] Login works: http://prestamos.gtwebops.com/login
- [ ] Admin dashboard loads
- [ ] Database connection working
- [ ] All translations in Spanish
- [ ] Currency showing Q (Quetzales)
- [ ] Loan simulator works

---

## 🔐 Default Admin Credentials

**Email:** admin@prestamos.local  
**Password:** admin123

**⚠️ IMPORTANT:** Change this password immediately after first login!

---

## 🆘 Troubleshooting

### 500 Error
```bash
php artisan config:clear
php artisan cache:clear
chmod -R 755 storage bootstrap/cache
```

### Storage Permission Issues
```bash
chmod -R 755 storage
chown -R your_username:your_username storage
```

### Routes Not Working
```bash
php artisan route:clear
php artisan config:cache
```

### Database Connection Error
- Check `.env` database credentials
- Ensure database exists in cPanel → MySQL Databases
- Verify user has permissions on database
