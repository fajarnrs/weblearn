#!/usr/bin/env bash
set -euo pipefail

# install.sh - One-click installer for Ourotech
# This script will extract the zip, install dependencies, and deploy the application

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ZIP_FILE=""
APP_DIR="/var/www/ourotech"
DOMAIN=""
DB_NAME="ourotech_db"
DB_USER="ourotech"
DB_PASS=""
DB_ROOT_PASS=""
ADMIN_EMAIL=""
SKIP_SSL=false

usage() {
  cat <<EOF
Usage: $0 --zip FILE --domain DOMAIN [OPTIONS]

Required:
  --zip FILE               Path to ourotech-deploy.zip or ourotech-deploy-full.zip
  --domain DOMAIN          Domain name (e.g., ourotech.my.id)

Database Options:
  --db-name NAME           Database name (default: ourotech_db)
  --db-user USER           Database user (default: ourotech)
  --db-pass PASS           Database password (will prompt if not provided)
  --db-root-pass PASS      MySQL root password (will prompt if not provided)

Other Options:
  --app-dir DIR            Application directory (default: /var/www/ourotech)
  --admin-email EMAIL      Admin email for Let's Encrypt (default: admin@DOMAIN)
  --skip-ssl               Skip SSL certificate installation
  -h, --help               Show this help

Example:
  sudo ./install.sh --zip ourotech-deploy-full.zip --domain ourotech.my.id

This will:
  1. Install system requirements (Apache, PHP, MariaDB, Composer, Certbot)
  2. Extract the application
  3. Setup database
  4. Configure environment
  5. Run migrations
  6. Setup Apache vhost
  7. Install SSL certificate
  8. Start the application

EOF
}

while [[ $# -gt 0 ]]; do
  case "$1" in
    --zip) ZIP_FILE="$2"; shift 2;;
    --domain) DOMAIN="$2"; shift 2;;
    --app-dir) APP_DIR="$2"; shift 2;;
    --db-name) DB_NAME="$2"; shift 2;;
    --db-user) DB_USER="$2"; shift 2;;
    --db-pass) DB_PASS="$2"; shift 2;;
    --db-root-pass) DB_ROOT_PASS="$2"; shift 2;;
    --admin-email) ADMIN_EMAIL="$2"; shift 2;;
    --skip-ssl) SKIP_SSL=true; shift;;
    -h|--help) usage; exit 0;;
    *) echo "Unknown argument: $1"; usage; exit 1;;
  esac
done

# Validation
if [[ -z "$ZIP_FILE" ]] || [[ -z "$DOMAIN" ]]; then
  echo "ERROR: --zip and --domain are required" >&2
  usage
  exit 1
fi

if [[ ! -f "$ZIP_FILE" ]]; then
  echo "ERROR: ZIP file not found: $ZIP_FILE" >&2
  exit 1
fi

if [[ $(id -u) -ne 0 ]]; then
  echo "ERROR: Please run this script as root or with sudo" >&2
  exit 1
fi

# Prompt for passwords if not provided
if [[ -z "$DB_ROOT_PASS" ]]; then
  read -sp "Enter MySQL root password: " DB_ROOT_PASS
  echo ""
fi

if [[ -z "$DB_PASS" ]]; then
  read -sp "Enter password for database user '$DB_USER': " DB_PASS
  echo ""
  read -sp "Confirm password: " DB_PASS_CONFIRM
  echo ""
  if [[ "$DB_PASS" != "$DB_PASS_CONFIRM" ]]; then
    echo "ERROR: Passwords do not match" >&2
    exit 1
  fi
fi

if [[ -z "$ADMIN_EMAIL" ]]; then
  ADMIN_EMAIL="admin@$DOMAIN"
fi

echo "========================================="
echo "Ourotech One-Click Installer"
echo "========================================="
echo "ZIP File: $ZIP_FILE"
echo "Domain: $DOMAIN"
echo "App Directory: $APP_DIR"
echo "Database: $DB_NAME"
echo "DB User: $DB_USER"
echo "Admin Email: $ADMIN_EMAIL"
echo "========================================="
echo ""
read -p "Continue with installation? (y/N) " -n 1 -r
echo ""
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
  echo "Installation cancelled"
  exit 0
fi

# Step 1: Install system requirements
echo ""
echo "[1/5] Installing system requirements..."
export DEBIAN_FRONTEND=noninteractive

apt-get update -qq

# Check if packages are installed
PACKAGES_TO_INSTALL=""
for pkg in apache2 php8.1 php8.1-fpm php8.1-mbstring php8.1-xml php8.1-zip php8.1-mysql \
           php8.1-curl php8.1-gd php8.1-bcmath unzip curl mariadb-server; do
  if ! dpkg -l | grep -q "^ii  $pkg "; then
    PACKAGES_TO_INSTALL="$PACKAGES_TO_INSTALL $pkg"
  fi
done

if [[ -n "$PACKAGES_TO_INSTALL" ]]; then
  echo "Installing:$PACKAGES_TO_INSTALL"
  apt-get install -y -qq $PACKAGES_TO_INSTALL > /dev/null 2>&1
  echo "✓ System packages installed"
else
  echo "✓ All required packages already installed"
fi

# Install Composer if not present
if ! command -v composer >/dev/null 2>&1; then
  echo "Installing Composer..."
  curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
  echo "✓ Composer installed"
fi

# Install Certbot if not present and not skipping SSL
if [[ "$SKIP_SSL" == false ]] && ! command -v certbot >/dev/null 2>&1; then
  echo "Installing Certbot..."
  apt-get install -y -qq certbot python3-certbot-apache > /dev/null 2>&1
  echo "✓ Certbot installed"
fi

# Enable required Apache modules
a2enmod rewrite ssl 2>/dev/null || true

# Step 2: Extract application
echo ""
echo "[2/5] Extracting application..."
mkdir -p "$APP_DIR"
unzip -q "$ZIP_FILE" -d /tmp/ourotech-extract

# Find the extracted directory (it might be ourotech/ or ourotech-main/ or similar)
EXTRACTED_DIR=$(find /tmp/ourotech-extract -mindepth 1 -maxdepth 1 -type d | head -1)
if [[ -z "$EXTRACTED_DIR" ]]; then
  echo "ERROR: Could not find extracted directory" >&2
  exit 1
fi

# Move files to app directory
rsync -a "$EXTRACTED_DIR/" "$APP_DIR/"
rm -rf /tmp/ourotech-extract
echo "✓ Application extracted to $APP_DIR"

# Step 3: Set ownership
chown -R www-data:www-data "$APP_DIR"

# Step 4: Make deploy script executable
chmod +x "$APP_DIR/deploy/deploy.sh"

# Step 5: Run deployment script
echo ""
echo "[3/5] Running deployment script..."
DEPLOY_ARGS=(
  --domain "$DOMAIN"
  --app-dir "$APP_DIR"
  --db-name "$DB_NAME"
  --db-user "$DB_USER"
  --db-pass "$DB_PASS"
  --db-root-pass "$DB_ROOT_PASS"
  --admin-email "$ADMIN_EMAIL"
)

if [[ "$SKIP_SSL" == true ]]; then
  DEPLOY_ARGS+=(--skip-ssl)
fi

"$APP_DIR/deploy/deploy.sh" "${DEPLOY_ARGS[@]}"

echo ""
echo "========================================="
echo "✓ Installation completed successfully!"
echo "========================================="
echo ""
echo "Your Ourotech application is now running!"
echo ""
echo "Next steps:"
echo ""
echo "1. Create your first admin user:"
echo "   cd $APP_DIR"
echo "   sudo -u www-data php artisan make:filament-user"
echo ""
echo "2. Access your application:"
if [[ "$SKIP_SSL" == false ]]; then
  echo "   Website:     https://$DOMAIN"
  echo "   Admin Panel: https://$DOMAIN/admin"
else
  echo "   Website:     http://$DOMAIN"
  echo "   Admin Panel: http://$DOMAIN/admin"
fi
echo ""
echo "3. Create sample profile (optional):"
echo "   cd $APP_DIR"
echo "   sudo -u www-data php artisan tinker"
echo "   >>> App\\Models\\SiteProfile::create(['owner_name' => 'Your Name', 'bio' => 'Your bio']);"
echo ""
echo "Logs:"
echo "   Application: $APP_DIR/storage/logs/laravel.log"
echo "   Apache:      /var/log/apache2/ourotech-error.log"
echo ""
echo "========================================="