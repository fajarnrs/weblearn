# Ourotech Deployment Guide

Panduan lengkap untuk deploy aplikasi Ourotech Laravel ke server baru.

## 📦 Isi Paket

Folder `deploy/` berisi:
- **install.sh** - Script installer otomatis one-click (recommended)
- **deploy.sh** - Script deployment manual/advanced
- **ourotech.conf.template** - Template Apache virtual host
- **README-deploy.md** - Dokumentasi ini

## 🚀 Metode 1: One-Click Installation (RECOMMENDED)

Cara termudah dan tercepat untuk deploy ke server baru.

### Prerequisites
- Server Ubuntu 20.04 / 22.04 / 24.04
- Akses root atau sudo
- Domain sudah pointing ke IP server (untuk SSL)

### Langkah-langkah

1. **Copy file zip ke server**
   ```bash
   scp ourotech-deploy-full.zip user@your-server:/tmp/
   ```

2. **Login ke server dan extract**
   ```bash
   ssh user@your-server
   cd /tmp
   unzip ourotech-deploy-full.zip
   cd ourotech/deploy
   ```

3. **Jalankan installer**
   ```bash
   sudo ./install.sh --zip /tmp/ourotech-deploy-full.zip --domain yourdomain.com
   ```
   
   Script akan:
   - ✅ Install semua dependencies (Apache, PHP, MariaDB, Composer, Certbot)
   - ✅ Extract aplikasi ke `/var/www/ourotech`
   - ✅ Setup database (akan prompt password)
   - ✅ Configure .env otomatis
   - ✅ Run migrations
   - ✅ Setup Apache vhost
   - ✅ Install SSL certificate (Let's Encrypt)
   - ✅ Start aplikasi

4. **Buat admin user**
   ```bash
   cd /var/www/ourotech
   sudo -u www-data php artisan make:filament-user
   ```

5. **Akses aplikasi**
   - Website: https://yourdomain.com
   - Admin Panel: https://yourdomain.com/admin

**Selesai! Aplikasi sudah running.**

---

## 🛠️ Metode 2: Manual Deployment

Untuk kontrol lebih lanjut atau troubleshooting.

### 1. Install System Requirements

```bash
sudo apt update
sudo apt install -y apache2 php8.1 php8.1-fpm php8.1-mbstring php8.1-xml \
    php8.1-zip php8.1-mysql php8.1-curl php8.1-gd php8.1-bcmath \
    mariadb-server unzip curl git

# Install Composer
curl -sS https://getcomposer.org/installer | sudo php -- \
    --install-dir=/usr/local/bin --filename=composer

# Install Certbot (for SSL)
sudo apt install -y certbot python3-certbot-apache
```

### 2. Extract Application

```bash
sudo mkdir -p /var/www/ourotech
sudo unzip ourotech-deploy-full.zip -d /tmp/extract
sudo rsync -a /tmp/extract/ourotech/ /var/www/ourotech/
sudo chown -R www-data:www-data /var/www/ourotech
```

### 3. Setup Database

```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE ourotech_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ourotech'@'localhost' IDENTIFIED BY 'YourSecurePassword';
GRANT ALL PRIVILEGES ON ourotech_db.* TO 'ourotech'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Configure Environment

```bash
cd /var/www/ourotech
sudo cp .env.example .env
sudo nano .env  # Edit sesuai kebutuhan
```

Update minimal:
```env
APP_URL=https://yourdomain.com
DB_DATABASE=ourotech_db
DB_USERNAME=ourotech
DB_PASSWORD=YourSecurePassword
```

Generate APP_KEY:
```bash
sudo -u www-data php artisan key:generate
```

### 5. Install Dependencies (jika pakai zip minimal)

```bash
cd /var/www/ourotech
sudo -u www-data composer install --no-dev --optimize-autoloader
```

### 6. Run Migrations & Setup

```bash
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan storage:link
sudo -u www-data php artisan config:cache
```

### 7. Setup Apache

```bash
sudo cp /var/www/ourotech/deploy/ourotech.conf.template \
    /etc/apache2/sites-available/ourotech.conf

# Replace placeholders
sudo sed -i "s|{{APP_DIR}}|/var/www/ourotech|g" \
    /etc/apache2/sites-available/ourotech.conf
sudo sed -i "s|{{DOMAIN}}|yourdomain.com|g" \
    /etc/apache2/sites-available/ourotech.conf

# Enable site and modules
sudo a2ensite ourotech.conf
sudo a2enmod rewrite ssl
sudo systemctl reload apache2
```

### 8. Install SSL Certificate

```bash
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

### 9. Set Permissions

```bash
sudo chown -R www-data:www-data /var/www/ourotech
sudo find /var/www/ourotech -type f -exec chmod 644 {} \;
sudo find /var/www/ourotech -type d -exec chmod 755 {} \;
sudo chmod -R 775 /var/www/ourotech/storage \
    /var/www/ourotech/bootstrap/cache
```

---

## 🔧 Using deploy.sh Script

Alternatif untuk automate langkah 4-9:

```bash
cd /var/www/ourotech/deploy
sudo ./deploy.sh \
    --domain yourdomain.com \
    --db-name ourotech_db \
    --db-user ourotech \
    --db-pass YourSecurePassword \
    --db-root-pass YourMySQLRootPassword
```

Options:
- `--skip-ssl` - Skip SSL installation
- `--skip-db` - Skip database creation
- `--app-dir /custom/path` - Custom installation path

---

## 📋 Post-Installation

### 1. Create Admin User
```bash
cd /var/www/ourotech
sudo -u www-data php artisan make:filament-user
```

### 2. Create Sample Profile (Optional)
```bash
sudo -u www-data php artisan tinker
```
```php
App\Models\SiteProfile::create([
    'owner_name' => 'Your Name',
    'bio' => '<p>Your bio here</p>',
    'social_links' => [
        ['platform' => 'email', 'url' => 'mailto:you@example.com'],
        ['platform' => 'github', 'url' => 'https://github.com/yourusername']
    ]
]);
```

### 3. Test Application
- Public site: https://yourdomain.com
- Admin panel: https://yourdomain.com/admin
- About page: https://yourdomain.com/about

---

## 🔍 Troubleshooting

### Check Logs
```bash
# Laravel logs
tail -f /var/www/ourotech/storage/logs/laravel.log

# Apache logs
tail -f /var/log/apache2/ourotech-error.log
```

### Permission Issues
```bash
sudo chown -R www-data:www-data /var/www/ourotech
sudo chmod -R 775 /var/www/ourotech/storage
```

### Clear Caches
```bash
cd /var/www/ourotech
sudo -u www-data php artisan cache:clear
sudo -u www-data php artisan config:clear
sudo -u www-data php artisan route:clear
sudo -u www-data php artisan view:clear
```

### Database Connection Error
```bash
# Test MySQL connection
mysql -u ourotech -p ourotech_db

# Check .env credentials
cat /var/www/ourotech/.env | grep DB_
```

---

## 📦 Zip Packages

Dua versi tersedia:

1. **ourotech-deploy.zip** (~750KB)
   - Tanpa `vendor/` directory
   - Harus run `composer install` di server
   - Butuh internet connection

2. **ourotech-deploy-full.zip** (~35MB)
   - Sudah include `vendor/`
   - Ready to use
   - Tidak butuh composer install

---

## 🔒 Security Notes

- File `.env` tidak included di zip (security)
- Ganti semua default passwords
- Set `APP_DEBUG=false` di production
- Aktifkan firewall (ufw):
  ```bash
  sudo ufw allow 'Apache Full'
  sudo ufw enable
  ```

---

## 📞 Support

Jika ada masalah:
1. Check logs (Laravel + Apache)
2. Verify permissions (`ls -la /var/www/ourotech`)
3. Test database connection
4. Check Apache config (`apache2ctl configtest`)

---

**Happy Deploying! 🚀**