# 🖥️ Installation Guide - Bare Metal

This guide covers installation directly on Ubuntu/Debian server without Docker.

## 📋 Prerequisites

### System Requirements
- Ubuntu 22.04/24.04 LTS or Debian 11/12
- 2GB RAM minimum (4GB recommended)
- 10GB disk space
- Root or sudo access

### Software Requirements
- PHP 8.3+
- Nginx or Apache
- MySQL 8.0+ or MariaDB 10.3+
- Composer 2.x
- Node.js 20+ & NPM
- Git

## 🚀 Step-by-Step Installation

### Step 1: Update System

```bash
sudo apt update && sudo apt upgrade -y
```

### Step 2: Install PHP 8.3

```bash
# Add PHP repository
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Install PHP and extensions
sudo apt install -y php8.3 php8.3-fpm php8.3-cli php8.3-common \
    php8.3-mysql php8.3-zip php8.3-gd php8.3-mbstring \
    php8.3-curl php8.3-xml php8.3-bcmath php8.3-intl \
    php8.3-soap php8.3-redis
```

### Step 3: Install MySQL

```bash
# Install MySQL Server
sudo apt install -y mysql-server

# Secure installation
sudo mysql_secure_installation

# Create database and user
sudo mysql -u root -p
```

```sql
CREATE DATABASE ourotech_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ourotech_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON ourotech_db.* TO 'ourotech_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 4: Install Nginx

```bash
sudo apt install -y nginx

# Start and enable
sudo systemctl start nginx
sudo systemctl enable nginx
```

### Step 5: Install Composer

```bash
cd ~
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer
```

### Step 6: Install Node.js & NPM

```bash
# Install Node.js 20.x
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# Verify installation
node --version
npm --version
```

### Step 7: Clone Application

```bash
# Navigate to web root
cd /var/www

# Clone repository
sudo git clone https://github.com/yourusername/ourotech.git
cd ourotech

# Set ownership
sudo chown -R www-data:www-data /var/www/ourotech
```

### Step 8: Configure Application

```bash
# Copy environment file
sudo cp .env.example .env

# Edit configuration
sudo nano .env
```

**Configure these variables:**

```env
APP_NAME="Ourotech Learning"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://learning.ourotech.my.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ourotech_db
DB_USERNAME=ourotech_user
DB_PASSWORD=your_secure_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=database
```

### Step 9: Install Dependencies

```bash
# Install PHP dependencies
sudo -u www-data composer install --no-dev --optimize-autoloader

# Install Node dependencies and build assets
sudo -u www-data npm ci
sudo -u www-data npm run build
```

### Step 10: Application Setup

```bash
# Generate application key
sudo -u www-data php artisan key:generate

# Run migrations
sudo -u www-data php artisan migrate --force

# Seed database
sudo -u www-data php artisan db:seed --force

# Create storage symlink
sudo -u www-data php artisan storage:link

# Optimize for production
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

### Step 11: Set Permissions

```bash
sudo chown -R www-data:www-data /var/www/ourotech
sudo chmod -R 755 /var/www/ourotech/storage
sudo chmod -R 755 /var/www/ourotech/bootstrap/cache
```

### Step 12: Configure Nginx

Create Nginx configuration:

```bash
sudo nano /etc/nginx/sites-available/ourotech
```

```nginx
server {
    listen 80;
    server_name learning.ourotech.my.id;
    root /var/www/ourotech/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    # Allow large file uploads
    client_max_body_size 50M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:

```bash
sudo ln -s /etc/nginx/sites-available/ourotech /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Step 13: Configure SSL with Let's Encrypt

```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d learning.ourotech.my.id

# Auto-renewal is configured automatically
# Test renewal:
sudo certbot renew --dry-run
```

### Step 14: Configure PHP-FPM

```bash
# Edit PHP-FPM pool configuration
sudo nano /etc/php/8.3/fpm/pool.d/www.conf
```

Recommended settings:

```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 500
```

Edit PHP configuration:

```bash
sudo nano /etc/php/8.3/fpm/php.ini
```

```ini
memory_limit = 256M
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
max_input_time = 300
date.timezone = Asia/Jakarta
```

Restart PHP-FPM:

```bash
sudo systemctl restart php8.3-fpm
```

### Step 15: Setup Scheduler (Cron)

```bash
# Edit crontab for www-data user
sudo crontab -u www-data -e
```

Add this line:

```
* * * * * cd /var/www/ourotech && php artisan schedule:run >> /dev/null 2>&1
```

### Step 16: Setup Queue Worker (Optional)

If using queues:

```bash
# Create systemd service
sudo nano /etc/systemd/system/ourotech-worker.service
```

```ini
[Unit]
Description=Ourotech Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/ourotech/artisan queue:work --tries=3

[Install]
WantedBy=multi-user.target
```

Enable and start:

```bash
sudo systemctl daemon-reload
sudo systemctl enable ourotech-worker
sudo systemctl start ourotech-worker
```

## ✅ Verification

### Check Services

```bash
# Check Nginx
sudo systemctl status nginx

# Check PHP-FPM
sudo systemctl status php8.3-fpm

# Check MySQL
sudo systemctl status mysql

# Check Queue Worker (if configured)
sudo systemctl status ourotech-worker
```

### Test Application

1. Open browser: `https://learning.ourotech.my.id`
2. Login with default credentials:
   - Email: `admin@ourotech.my.id`
   - Password: `password`
3. ⚠️ Change password immediately!

## 🔄 Updates & Maintenance

### Update Application

```bash
cd /var/www/ourotech

# Backup database first!
mysqldump -u ourotech_user -p ourotech_db > backup_$(date +%Y%m%d).sql

# Pull latest code
sudo -u www-data git pull origin main

# Update dependencies
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data npm ci && npm run build

# Run migrations
sudo -u www-data php artisan migrate --force

# Clear and cache
sudo -u www-data php artisan optimize:clear
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache

# Restart services
sudo systemctl restart php8.3-fpm
```

### Backup Database

```bash
# Create backup
mysqldump -u ourotech_user -p ourotech_db > backup_$(date +%Y%m%d).sql

# Restore backup
mysql -u ourotech_user -p ourotech_db < backup_20250127.sql
```

### Backup Files

```bash
# Backup uploads
tar -czf storage_$(date +%Y%m%d).tar.gz storage/app/public

# Backup entire application
tar -czf ourotech_$(date +%Y%m%d).tar.gz /var/www/ourotech \
    --exclude='node_modules' --exclude='vendor'
```

## 🐛 Troubleshooting

### Permission Issues

```bash
sudo chown -R www-data:www-data /var/www/ourotech
sudo chmod -R 755 /var/www/ourotech/storage
sudo chmod -R 755 /var/www/ourotech/bootstrap/cache
```

### 500 Internal Server Error

```bash
# Check Laravel logs
sudo tail -f /var/www/ourotech/storage/logs/laravel.log

# Check Nginx error logs
sudo tail -f /var/log/nginx/error.log

# Check PHP-FPM logs
sudo tail -f /var/log/php8.3-fpm.log
```

### Database Connection Error

```bash
# Test MySQL connection
mysql -u ourotech_user -p -h 127.0.0.1 ourotech_db

# Check .env file credentials
cat /var/www/ourotech/.env | grep DB_
```

### 502 Bad Gateway

```bash
# Check PHP-FPM is running
sudo systemctl status php8.3-fpm

# Check PHP-FPM socket
ls -l /var/run/php/php8.3-fpm.sock

# Restart PHP-FPM
sudo systemctl restart php8.3-fpm
```

## 🔒 Security Checklist

- [ ] Firewall configured (UFW)
- [ ] SSL certificate installed
- [ ] Strong database passwords
- [ ] `APP_DEBUG=false` in production
- [ ] Regular security updates
- [ ] Fail2ban configured (optional)
- [ ] Regular backups scheduled
- [ ] File permissions correct
- [ ] Admin password changed
- [ ] Monitor logs regularly

### Configure Firewall

```bash
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

## 📞 Support

For issues, contact: support@ourotech.my.id

## 📚 Additional Resources

- [Docker Installation](INSTALL_DOCKER.md)
- [Configuration Guide](CONFIGURATION.md)
- [Deployment Best Practices](DEPLOYMENT.md)
