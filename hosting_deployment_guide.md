# 🚀 Zila Seba BD - Production Hosting & Deployment Guide

This guide provides step-by-step instructions for hosting the **Zila Seba BD** application on **cPanel / Shared Hosting**, **VPS (Ubuntu/Nginx)**, or **Cloud Hosting**.

---

## 📋 Pre-Deployment Checklist

Before deploying, ensure your hosting server meets the following requirements:
- **PHP Version**: 8.2 or 8.3+ (with extensions: `pdo`, `pdo_mysql`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `gd`)
- **Database**: MySQL 8.0+ or MariaDB 10.4+ (or SQLite)
- **Web Server**: Apache (with `mod_rewrite` enabled) or Nginx
- **Composer**: Installed on server (or run locally before zip upload)

---

## 🛠️ Option 1: cPanel / Shared Hosting Deployment

### Step 1: Upload Files & Public Folder Setup
1. Zip your project directory (excluding `node_modules` and `.git`).
2. Upload and extract the zip file into your cPanel root directory (e.g. `public_html` or `/home/username/zila-seba`).
3. If hosting in a subfolder or root `public_html`, ensure the root `.htaccess` points requests to `public/` directory (included automatically in the project).

### Step 2: Configure Environment Variables (`.env`)
1. In cPanel File Manager, copy `.env.example` to `.env`.
2. Edit `.env` and set your production values:
```env
APP_NAME="Zila Seba BD"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database Settings
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cpaneluser_zilaseba
DB_USERNAME=cpaneluser_dbuser
DB_PASSWORD=your_secure_password

# Mail Settings (Resend or Gmail SMTP)
RESEND_API_KEY=re_your_resend_api_key
MAIL_MAILER=resend
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="Zila Seba BD"
```

### Step 3: Database & Admin Setup
1. In cPanel **MySQL Databases**, create a new database and user, then assign all privileges.
2. Open cPanel **Terminal** or SSH, navigate to project folder, and run:
```bash
# 1. Generate Application Key
php artisan key:generate

# 2. Run Database Migrations & Seeders
php artisan migrate --seed --force

# 3. Create Storage Link (Public Storage)
php artisan storage:link

# 4. Cache & Optimize
php artisan optimize
```

---

## 🖥️ Option 2: VPS (Ubuntu / Nginx / MySQL) Deployment

### Step 1: Clone & Install Dependencies
```bash
cd /var/www
git clone https://github.com/Sohagsrz/zila-seba.git
cd zila-seba

composer install --no-dev --optimize-autoloader
cp .env.example .env
```

### Step 2: Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/zila-seba
sudo chmod -R 775 /var/www/zila-seba/storage /var/www/zila-seba/bootstrap/cache
```

### Step 3: Run Deployment Commands
```bash
php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
php artisan optimize
```

---

## 🔑 Default Admin Login Details

After running `php artisan db:seed`, your initial Super Admin credentials will be:
- **Admin Panel URL**: `https://yourdomain.com/admin/login`
- **Email**: `admin@admin.com`
- **Password**: `password`

*(Please change the password immediately from the Admin Panel after first login!)*

---

## ⚡ Useful Maintenance Commands

| Action | Command |
|---|---|
| Clear all caches | `php artisan optimize:clear` |
| Re-cache for production | `php artisan optimize` |
| View active routes | `php artisan route:list` |
| Re-link public storage | `php artisan storage:link` |
