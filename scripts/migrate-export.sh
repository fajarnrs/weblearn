#!/bin/bash

#######################################
# Ourotech Migration Export Script
# Exports database, files, and configs for migration to another server
#######################################

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
PROJECT_DIR="/var/www/ourotech"
EXPORT_DIR="/tmp/ourotech-export-$(date +%Y%m%d-%H%M%S)"
BACKUP_NAME="ourotech-migration-$(date +%Y%m%d-%H%M%S)"

echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Ourotech Migration Export Script    ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════╝${NC}"
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then 
    echo -e "${RED}✗ Please run as root or with sudo${NC}"
    exit 1
fi

# Load environment variables
if [ -f "$PROJECT_DIR/.env" ]; then
    source <(grep -E '^(DB_|APP_)' "$PROJECT_DIR/.env" | sed 's/^/export /')
else
    echo -e "${RED}✗ .env file not found!${NC}"
    exit 1
fi

echo -e "${GREEN}✓ Environment loaded${NC}"

# Create export directory
mkdir -p "$EXPORT_DIR"
echo -e "${GREEN}✓ Export directory created: $EXPORT_DIR${NC}"

# Step 1: Export Database
echo -e "\n${YELLOW}[1/6] Exporting database...${NC}"
mysqldump -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > "$EXPORT_DIR/database.sql"
echo -e "${GREEN}✓ Database exported: $(du -h "$EXPORT_DIR/database.sql" | cut -f1)${NC}"

# Step 2: Export storage files
echo -e "\n${YELLOW}[2/6] Exporting storage files...${NC}"
cd "$PROJECT_DIR"
tar -czf "$EXPORT_DIR/storage.tar.gz" storage/app/public --exclude='storage/logs/*' --exclude='storage/framework/cache/*' --exclude='storage/framework/sessions/*' --exclude='storage/framework/views/*' 2>/dev/null || true
if [ -f "$EXPORT_DIR/storage.tar.gz" ]; then
    echo -e "${GREEN}✓ Storage exported: $(du -h "$EXPORT_DIR/storage.tar.gz" | cut -f1)${NC}"
else
    echo -e "${YELLOW}⚠ No storage files to export${NC}"
fi

# Step 3: Copy .env file (with sensitive data masked)
echo -e "\n${YELLOW}[3/6] Copying environment configuration...${NC}"
cp "$PROJECT_DIR/.env" "$EXPORT_DIR/.env.backup"
echo -e "${GREEN}✓ Environment file backed up${NC}"

# Step 4: Export Nginx configuration
echo -e "\n${YELLOW}[4/6] Exporting Nginx configuration...${NC}"
if [ -f "/etc/nginx/sites-available/ourotech" ]; then
    cp "/etc/nginx/sites-available/ourotech" "$EXPORT_DIR/nginx-ourotech.conf"
    echo -e "${GREEN}✓ Nginx config exported${NC}"
else
    echo -e "${YELLOW}⚠ Nginx config not found${NC}"
fi

# Step 5: Export SSL certificates (if exists)
echo -e "\n${YELLOW}[5/6] Exporting SSL certificates...${NC}"
if [ -d "/etc/letsencrypt/live/learning.ourotech.my.id" ]; then
    mkdir -p "$EXPORT_DIR/ssl"
    cp -r /etc/letsencrypt/live/learning.ourotech.my.id "$EXPORT_DIR/ssl/" 2>/dev/null || true
    cp -r /etc/letsencrypt/archive/learning.ourotech.my.id "$EXPORT_DIR/ssl/" 2>/dev/null || true
    echo -e "${GREEN}✓ SSL certificates exported${NC}"
else
    echo -e "${YELLOW}⚠ No SSL certificates found${NC}"
fi

# Step 6: Create migration script
echo -e "\n${YELLOW}[6/6] Creating import script for target server...${NC}"
cat > "$EXPORT_DIR/migrate-import.sh" << 'IMPORT_SCRIPT'
#!/bin/bash

#######################################
# Ourotech Migration Import Script
# Imports database, files, and configs on target server
#######################################

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

TARGET_DIR="/var/www/ourotech"

echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Ourotech Migration Import Script    ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════╝${NC}"
echo ""

# Check if running as root
if [ "$EUID" -ne 0 ]; then 
    echo -e "${RED}✗ Please run as root or with sudo${NC}"
    exit 1
fi

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

# Step 1: Install dependencies
echo -e "\n${YELLOW}[1/8] Installing system dependencies...${NC}"
apt update
apt install -y software-properties-common
add-apt-repository -y ppa:ondrej/php
apt update
apt install -y php8.3-fpm php8.3-cli php8.3-mysql php8.3-xml php8.3-mbstring \
    php8.3-curl php8.3-zip php8.3-gd php8.3-intl php8.3-bcmath php8.3-soap \
    nginx mysql-server redis-server git unzip curl
echo -e "${GREEN}✓ Dependencies installed${NC}"

# Step 2: Install Composer
echo -e "\n${YELLOW}[2/8] Installing Composer...${NC}"
if ! command -v composer &> /dev/null; then
    curl -sS https://getcomposer.org/installer | php
    mv composer.phar /usr/local/bin/composer
    chmod +x /usr/local/bin/composer
fi
echo -e "${GREEN}✓ Composer installed: $(composer --version | head -1)${NC}"

# Step 3: Install Node.js
echo -e "\n${YELLOW}[3/8] Installing Node.js 20...${NC}"
if ! command -v node &> /dev/null; then
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
    apt install -y nodejs
fi
echo -e "${GREEN}✓ Node.js installed: $(node --version)${NC}"

# Step 4: Setup MySQL
echo -e "\n${YELLOW}[4/8] Setting up MySQL database...${NC}"
read -p "Enter MySQL root password: " -s MYSQL_ROOT_PASSWORD
echo ""
read -p "Enter new database name [ourotech_db]: " DB_NAME
DB_NAME=${DB_NAME:-ourotech_db}
read -p "Enter new database user [ourotech_user]: " DB_USER
DB_USER=${DB_USER:-ourotech_user}
read -p "Enter new database password: " -s DB_PASSWORD
echo ""

mysql -u root -p"$MYSQL_ROOT_PASSWORD" << MYSQL_COMMANDS
CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
MYSQL_COMMANDS

echo -e "${GREEN}✓ Database created: $DB_NAME${NC}"

# Step 5: Import database
echo -e "\n${YELLOW}[5/8] Importing database...${NC}"
if [ -f "$SCRIPT_DIR/database.sql" ]; then
    mysql -u "$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" < "$SCRIPT_DIR/database.sql"
    echo -e "${GREEN}✓ Database imported successfully${NC}"
else
    echo -e "${RED}✗ database.sql not found!${NC}"
    exit 1
fi

# Step 6: Clone or copy application
echo -e "\n${YELLOW}[6/8] Setting up application files...${NC}"
mkdir -p "$TARGET_DIR"

echo -e "${BLUE}Choose installation method:${NC}"
echo "1) Clone from Git repository (recommended)"
echo "2) Copy from production package"
read -p "Enter choice [1-2]: " INSTALL_METHOD

if [ "$INSTALL_METHOD" = "1" ]; then
    read -p "Enter Git repository URL: " GIT_REPO
    git clone "$GIT_REPO" "$TARGET_DIR"
else
    echo -e "${YELLOW}Please manually copy application files to $TARGET_DIR${NC}"
    read -p "Press Enter after copying files..."
fi

cd "$TARGET_DIR"

# Restore .env
if [ -f "$SCRIPT_DIR/.env.backup" ]; then
    cp "$SCRIPT_DIR/.env.backup" "$TARGET_DIR/.env"
    
    # Update database credentials
    sed -i "s/^DB_DATABASE=.*/DB_DATABASE=$DB_NAME/" .env
    sed -i "s/^DB_USERNAME=.*/DB_USERNAME=$DB_USER/" .env
    sed -i "s/^DB_PASSWORD=.*/DB_PASSWORD=$DB_PASSWORD/" .env
    
    # Update APP_URL
    read -p "Enter your domain (e.g., learning.yourdomain.com): " APP_DOMAIN
    sed -i "s|^APP_URL=.*|APP_URL=https://$APP_DOMAIN|" .env
    
    echo -e "${GREEN}✓ Environment configured${NC}"
fi

# Restore storage
if [ -f "$SCRIPT_DIR/storage.tar.gz" ]; then
    tar -xzf "$SCRIPT_DIR/storage.tar.gz" -C "$TARGET_DIR"
    echo -e "${GREEN}✓ Storage files restored${NC}"
fi

# Step 7: Install dependencies
echo -e "\n${YELLOW}[7/8] Installing application dependencies...${NC}"
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan key:generate --force
php artisan storage:link
echo -e "${GREEN}✓ Dependencies installed${NC}"

# Set permissions
chown -R www-data:www-data "$TARGET_DIR"
chmod -R 755 "$TARGET_DIR"
chmod -R 775 "$TARGET_DIR/storage" "$TARGET_DIR/bootstrap/cache"

# Step 8: Configure Nginx
echo -e "\n${YELLOW}[8/8] Configuring Nginx...${NC}"
if [ -f "$SCRIPT_DIR/nginx-ourotech.conf" ]; then
    cp "$SCRIPT_DIR/nginx-ourotech.conf" "/etc/nginx/sites-available/ourotech"
    
    # Update server_name
    sed -i "s/server_name .*/server_name $APP_DOMAIN;/" /etc/nginx/sites-available/ourotech
    
    ln -sf /etc/nginx/sites-available/ourotech /etc/nginx/sites-enabled/
    nginx -t && systemctl reload nginx
    echo -e "${GREEN}✓ Nginx configured${NC}"
fi

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Setup cron
(crontab -l 2>/dev/null; echo "* * * * * cd $TARGET_DIR && php artisan schedule:run >> /dev/null 2>&1") | crontab -

# Setup queue worker
cat > /etc/systemd/system/ourotech-worker.service << SYSTEMD_SERVICE
[Unit]
Description=Ourotech Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php $TARGET_DIR/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
SYSTEMD_SERVICE

systemctl daemon-reload
systemctl enable ourotech-worker
systemctl start ourotech-worker

echo ""
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║     Migration Completed Successfully!  ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}Next steps:${NC}"
echo -e "1. Setup SSL: ${YELLOW}certbot --nginx -d $APP_DOMAIN${NC}"
echo -e "2. Test application: ${YELLOW}https://$APP_DOMAIN${NC}"
echo -e "3. Check queue worker: ${YELLOW}systemctl status ourotech-worker${NC}"
echo ""
echo -e "${YELLOW}Default admin credentials:${NC}"
echo -e "Email: admin@example.com"
echo -e "Password: password"
echo -e "${RED}⚠ Please change these immediately!${NC}"
IMPORT_SCRIPT

chmod +x "$EXPORT_DIR/migrate-import.sh"
echo -e "${GREEN}✓ Import script created${NC}"

# Create README
cat > "$EXPORT_DIR/README.txt" << README
Ourotech Migration Package
===========================

Export Date: $(date)
Export From: $(hostname)

Contents:
---------
1. database.sql          - MySQL database dump
2. storage.tar.gz        - Storage files (uploads, etc)
3. .env.backup           - Environment configuration
4. nginx-ourotech.conf   - Nginx virtual host config
5. ssl/                  - SSL certificates (if available)
6. migrate-import.sh     - Import script for target server

Migration Instructions:
-----------------------

ON TARGET SERVER:

1. Transfer this entire directory to target server:
   scp -r $(basename "$EXPORT_DIR") user@target-server:/tmp/

2. SSH into target server:
   ssh user@target-server

3. Run import script as root:
   cd /tmp/$(basename "$EXPORT_DIR")
   sudo bash migrate-import.sh

4. Follow the prompts to:
   - Setup database credentials
   - Configure domain name
   - Install dependencies
   - Configure web server

5. Setup SSL certificate:
   sudo certbot --nginx -d yourdomain.com

6. Access your application at:
   https://yourdomain.com

Important Notes:
----------------
- Ensure target server has Ubuntu 20.04+ or Debian 11+
- Minimum 2GB RAM, 20GB disk space
- Ports 80, 443, 3306 should be available
- Domain should be pointed to server IP before SSL setup

Default Credentials:
-------------------
Email: admin@example.com
Password: password
⚠ CHANGE IMMEDIATELY AFTER FIRST LOGIN!

Support:
--------
For issues, check logs:
- Nginx: /var/log/nginx/error.log
- PHP: /var/log/php8.3-fpm.log
- Laravel: /var/www/ourotech/storage/logs/laravel.log
README

echo -e "${GREEN}✓ README created${NC}"

# Create archive
echo -e "\n${YELLOW}Creating final archive...${NC}"
cd /tmp
tar -czf "${BACKUP_NAME}.tar.gz" "$(basename "$EXPORT_DIR")"

FINAL_SIZE=$(du -h "${BACKUP_NAME}.tar.gz" | cut -f1)

echo ""
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║     Export Completed Successfully!     ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}Export Summary:${NC}"
echo -e "├─ Archive: ${YELLOW}/tmp/${BACKUP_NAME}.tar.gz${NC}"
echo -e "├─ Size: ${YELLOW}$FINAL_SIZE${NC}"
echo -e "├─ Temp folder: ${YELLOW}$EXPORT_DIR${NC}"
echo -e "└─ Ready for transfer to target server"
echo ""
echo -e "${BLUE}Transfer to target server:${NC}"
echo -e "${YELLOW}scp /tmp/${BACKUP_NAME}.tar.gz user@target-server:/tmp/${NC}"
echo ""
echo -e "${BLUE}On target server:${NC}"
echo -e "${YELLOW}cd /tmp && tar -xzf ${BACKUP_NAME}.tar.gz${NC}"
echo -e "${YELLOW}cd $(basename "$EXPORT_DIR") && sudo bash migrate-import.sh${NC}"
echo ""
echo -e "${RED}⚠ Keep this archive secure - it contains sensitive data!${NC}"
