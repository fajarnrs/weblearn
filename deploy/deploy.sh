#!/usr/bin/env bash
set -euo pipefail

# deploy.sh - Automated deployment script for Ourotech
# Usage: sudo ./deploy.sh --domain ourotech.my.id --db-name ourotech_db --db-user ourotech --db-pass YourPassword

APP_DIR="/var/www/ourotech"
DOMAIN=""
DB_NAME="ourotech_db"
DB_USER="ourotech"
DB_PASS=""
DB_ROOT_PASS=""
WWW_USER="www-data"
ADMIN_EMAIL="admin@ourotech.my.id"
SKIP_SSL=false
SKIP_DB=false

usage() {
  cat <<EOF
Usage: $0 --domain DOMAIN [OPTIONS]

Required:
  --domain DOMAIN           Domain name (e.g., ourotech.my.id)

Optional:
  --app-dir DIR            Application directory (default: /var/www/ourotech)
  --db-name NAME           Database name (default: ourotech_db)
  --db-user USER           Database user (default: ourotech)
  --db-pass PASS           Database password (required for DB creation)
  --db-root-pass PASS      MySQL root password (for DB creation)
  --admin-email EMAIL      Admin email for Let's Encrypt (default: admin@DOMAIN)
  --skip-ssl               Skip SSL certificate installation
  --skip-db                Skip database creation
  -h, --help               Show this help

This script will automatically:
 1. Setup database (create DB and user)
 2. Install composer dependencies (if needed)
 3. Configure .env file
 4. Generate APP_KEY
 5. Run migrations
 6. Create storage link
 7. Set proper permissions
 8. Configure Apache vhost
 9. Install SSL certificate (Let's Encrypt)
 10. Reload services

Example:
  sudo ./deploy.sh --domain ourotech.my.id --db-pass SecurePass123 --db-root-pass root123
EOF
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    --app-dir) APP_DIR="$2"; shift 2;;
    --domain) DOMAIN="$2"; shift 2;;
    --db-name) DB_NAME="$2"; shift 2;;
    --db-user) DB_USER="$2"; shift 2;;
    --db-pass) DB_PASS="$2"; shift 2;;
    --db-root-pass) DB_ROOT_PASS="$2"; shift 2;;
    --admin-email) ADMIN_EMAIL="$2"; shift 2;;
    --skip-ssl) SKIP_SSL=true; shift;;
    --skip-db) SKIP_DB=false; shift;;
    -h|--help) usage; exit 0;;
    *) echo "Unknown argument: $1"; usage; exit 1;;
  esac
done

# Validation
if [[ -z "$DOMAIN" ]]; then
  echo "ERROR: --domain is required" >&2
  usage
  exit 1
fi

if [[ $(id -u) -ne 0 ]]; then
  echo "ERROR: Please run this script as root or with sudo" >&2
  exit 1
fi

if [[ -z "$ADMIN_EMAIL" ]] || [[ "$ADMIN_EMAIL" == "admin@ourotech.my.id" ]]; then
  ADMIN_EMAIL="admin@$DOMAIN"
fi

echo "========================================="
echo "Ourotech Automated Deployment"
echo "========================================="
echo "Domain: $DOMAIN"
echo "App Directory: $APP_DIR"
echo "Database: $DB_NAME"
echo "DB User: $DB_USER"
echo "========================================="
echo ""

# Step 1: Create database and user
if [[ "$SKIP_DB" == false ]]; then
  echo "[1/10] Setting up database..."
  if [[ -n "$DB_ROOT_PASS" ]]; then
    mysql -u root -p"$DB_ROOT_PASS" <<EOF
CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
EOF
    echo "✓ Database created successfully"
  else
    echo "⚠ Skipping database creation (no root password provided)"
    echo "  Please create database manually:"
    echo "  CREATE DATABASE $DB_NAME;"
  fi
else
  echo "[1/10] Skipping database setup"
fi

# Step 2: Ensure app directory exists
echo "[2/10] Preparing application directory..."
mkdir -p "$APP_DIR"
cd "$APP_DIR"

# Step 3: Install composer dependencies
if command -v composer >/dev/null 2>&1 && [[ -f "$APP_DIR/composer.json" ]]; then
  if [[ ! -d "$APP_DIR/vendor" ]]; then
    echo "[3/10] Installing composer dependencies..."
    su -s /bin/bash -c "cd $APP_DIR && composer install --no-dev --optimize-autoloader --no-interaction" $WWW_USER
    echo "✓ Composer dependencies installed"
  else
    echo "[3/10] Composer dependencies already installed, skipping..."
  fi
else
  echo "[3/10] Skipping composer install (not needed or composer not found)"
fi

# Step 4: Configure .env
echo "[4/10] Configuring .env file..."
if [[ ! -f "$APP_DIR/.env" ]]; then
  cp "$APP_DIR/.env.example" "$APP_DIR/.env"
  echo "✓ .env file created from .env.example"
fi

# Update .env with provided values
sed -i "s|^APP_URL=.*|APP_URL=https://$DOMAIN|g" "$APP_DIR/.env"
sed -i "s|^DB_DATABASE=.*|DB_DATABASE=$DB_NAME|g" "$APP_DIR/.env"
sed -i "s|^DB_USERNAME=.*|DB_USERNAME=$DB_USER|g" "$APP_DIR/.env"
sed -i "s|^DB_PASSWORD=.*|DB_PASSWORD=$DB_PASS|g" "$APP_DIR/.env"
sed -i "s|^APP_ENV=.*|APP_ENV=production|g" "$APP_DIR/.env"
sed -i "s|^APP_DEBUG=.*|APP_DEBUG=false|g" "$APP_DIR/.env"

echo "✓ .env configured"

# Step 5: Generate APP_KEY if not set
echo "[5/10] Generating application key..."
if ! grep -q "APP_KEY=base64:" "$APP_DIR/.env"; then
  su -s /bin/bash -c "cd $APP_DIR && php artisan key:generate --force" $WWW_USER
  echo "✓ Application key generated"
else
  echo "✓ Application key already set"
fi

# Step 6: Set permissions
echo "[6/10] Setting permissions..."
chown -R $WWW_USER:$WWW_USER "$APP_DIR"
find "$APP_DIR" -type f -exec chmod 644 {} \;
find "$APP_DIR" -type d -exec chmod 755 {} \;
chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache" 2>/dev/null || true
echo "✓ Permissions set"

# Step 7: Run migrations
echo "[7/10] Running database migrations..."
su -s /bin/bash -c "cd $APP_DIR && php artisan migrate --force" $WWW_USER
echo "✓ Migrations completed"

# Step 8: Create storage link
echo "[8/10] Creating storage symlink..."
su -s /bin/bash -c "cd $APP_DIR && php artisan storage:link --force" $WWW_USER 2>/dev/null || true
echo "✓ Storage link created"

# Step 9: Configure Apache vhost
echo "[9/10] Configuring Apache virtual host..."
VHOST_FILE="/etc/apache2/sites-available/ourotech.conf"

cat > "$VHOST_FILE" <<EOF
<VirtualHost *:80>
    ServerName $DOMAIN
    ServerAlias www.$DOMAIN

    ServerAdmin $ADMIN_EMAIL
    DocumentRoot $APP_DIR/public

    <Directory $APP_DIR/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/ourotech-error.log
    CustomLog \${APACHE_LOG_DIR}/ourotech-access.log combined

    # Redirect to HTTPS (will be configured by certbot)
</VirtualHost>
EOF

# Enable site and required modules
a2enmod rewrite ssl 2>/dev/null || true
a2ensite ourotech.conf

# Test Apache configuration
if apache2ctl configtest 2>&1 | grep -q "Syntax OK"; then
  echo "✓ Apache configuration valid"
else
  echo "⚠ Apache configuration has warnings, but continuing..."
fi

# Reload Apache
systemctl reload apache2

# Step 10: Install SSL certificate
if [[ "$SKIP_SSL" == false ]]; then
  echo "[10/10] Installing SSL certificate..."
  
  if command -v certbot >/dev/null 2>&1; then
    # Check if certificate already exists
    if certbot certificates 2>/dev/null | grep -q "$DOMAIN"; then
      echo "✓ SSL certificate already exists for $DOMAIN"
    else
      echo "Requesting SSL certificate from Let's Encrypt..."
      certbot --apache -d "$DOMAIN" -d "www.$DOMAIN" \
        --non-interactive --agree-tos --email "$ADMIN_EMAIL" \
        --redirect || {
        echo "⚠ SSL certificate installation failed. You can run manually:"
        echo "  sudo certbot --apache -d $DOMAIN -d www.$DOMAIN"
      }
    fi
  else
    echo "⚠ Certbot not found. Install it with:"
    echo "  sudo apt install certbot python3-certbot-apache"
    echo "  Then run: sudo certbot --apache -d $DOMAIN -d www.$DOMAIN"
  fi
else
  echo "[10/10] Skipping SSL installation (--skip-ssl provided)"
fi

# Final cache clear
echo ""
echo "Clearing caches..."
su -s /bin/bash -c "cd $APP_DIR && php artisan config:cache" $WWW_USER
su -s /bin/bash -c "cd $APP_DIR && php artisan route:cache" $WWW_USER
su -s /bin/bash -c "cd $APP_DIR && php artisan view:cache" $WWW_USER

# Restart services
echo "Restarting services..."
systemctl restart php8.1-fpm 2>/dev/null || systemctl restart php8.2-fpm 2>/dev/null || true
systemctl reload apache2

echo ""
echo "========================================="
echo "✓ Deployment completed successfully!"
echo "========================================="
echo ""
echo "Next steps:"
echo "1. Create admin user:"
echo "   cd $APP_DIR && php artisan make:filament-user"
echo ""
echo "2. Visit your site:"
if [[ "$SKIP_SSL" == false ]]; then
  echo "   https://$DOMAIN"
  echo "   https://$DOMAIN/admin (admin panel)"
else
  echo "   http://$DOMAIN"
  echo "   http://$DOMAIN/admin (admin panel)"
fi
echo ""
echo "3. Check logs if needed:"
echo "   tail -f /var/log/apache2/ourotech-error.log"
echo "   tail -f $APP_DIR/storage/logs/laravel.log"
echo ""
echo "========================================="