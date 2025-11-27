#!/bin/bash

###############################################################################
# Ourotech Learning Platform - Deployment Script
# This script automates the deployment process
###############################################################################

set -e  # Exit on error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
APP_DIR="/var/www/ourotech"
PHP_VERSION="8.3"
WEB_USER="www-data"

# Functions
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_info() {
    echo -e "${YELLOW}ℹ $1${NC}"
}

check_root() {
    if [ "$EUID" -ne 0 ]; then 
        print_error "Please run as root or with sudo"
        exit 1
    fi
}

backup_database() {
    print_info "Creating database backup..."
    BACKUP_FILE="backup_$(date +%Y%m%d_%H%M%S).sql"
    
    if sudo -u $WEB_USER php $APP_DIR/artisan db:backup > $APP_DIR/storage/backups/$BACKUP_FILE 2>/dev/null; then
        print_success "Database backed up to: storage/backups/$BACKUP_FILE"
    else
        print_info "Database backup skipped (artisan command may not exist)"
    fi
}

backup_files() {
    print_info "Creating file backup..."
    BACKUP_DIR="$APP_DIR/storage/backups"
    mkdir -p $BACKUP_DIR
    
    tar -czf $BACKUP_DIR/storage_$(date +%Y%m%d_%H%M%S).tar.gz \
        -C $APP_DIR storage/app/public \
        --exclude='*.log' 2>/dev/null || true
    
    print_success "Files backed up"
}

enable_maintenance() {
    print_info "Enabling maintenance mode..."
    sudo -u $WEB_USER php $APP_DIR/artisan down --retry=60
    print_success "Maintenance mode enabled"
}

disable_maintenance() {
    print_info "Disabling maintenance mode..."
    sudo -u $WEB_USER php $APP_DIR/artisan up
    print_success "Maintenance mode disabled"
}

pull_code() {
    print_info "Pulling latest code..."
    cd $APP_DIR
    sudo -u $WEB_USER git pull origin main
    print_success "Code updated"
}

install_dependencies() {
    print_info "Installing Composer dependencies..."
    sudo -u $WEB_USER composer install --no-dev --optimize-autoloader --no-interaction
    print_success "Composer dependencies installed"
    
    print_info "Installing NPM dependencies..."
    sudo -u $WEB_USER npm ci
    print_success "NPM dependencies installed"
}

build_assets() {
    print_info "Building frontend assets..."
    sudo -u $WEB_USER npm run build
    print_success "Assets built"
}

run_migrations() {
    print_info "Running database migrations..."
    sudo -u $WEB_USER php $APP_DIR/artisan migrate --force
    print_success "Migrations completed"
}

optimize_application() {
    print_info "Optimizing application..."
    
    # Clear old caches
    sudo -u $WEB_USER php $APP_DIR/artisan optimize:clear
    
    # Cache configuration
    sudo -u $WEB_USER php $APP_DIR/artisan config:cache
    sudo -u $WEB_USER php $APP_DIR/artisan route:cache
    sudo -u $WEB_USER php $APP_DIR/artisan view:cache
    
    print_success "Application optimized"
}

set_permissions() {
    print_info "Setting correct permissions..."
    chown -R $WEB_USER:$WEB_USER $APP_DIR
    chmod -R 755 $APP_DIR/storage
    chmod -R 755 $APP_DIR/bootstrap/cache
    print_success "Permissions set"
}

restart_services() {
    print_info "Restarting services..."
    
    # Restart PHP-FPM
    systemctl restart php$PHP_VERSION-fpm
    print_success "PHP-FPM restarted"
    
    # Restart Nginx
    systemctl reload nginx
    print_success "Nginx reloaded"
    
    # Restart queue worker if exists
    if systemctl is-active --quiet ourotech-worker; then
        systemctl restart ourotech-worker
        print_success "Queue worker restarted"
    fi
}

# Main deployment process
main() {
    echo ""
    echo "======================================"
    echo " Ourotech Deployment Script"
    echo "======================================"
    echo ""
    
    check_root
    
    # Create backup
    backup_database
    backup_files
    
    # Enable maintenance mode
    enable_maintenance
    
    # Update code
    pull_code
    
    # Install dependencies
    install_dependencies
    
    # Build assets
    build_assets
    
    # Run migrations
    run_migrations
    
    # Optimize
    optimize_application
    
    # Fix permissions
    set_permissions
    
    # Restart services
    restart_services
    
    # Disable maintenance mode
    disable_maintenance
    
    echo ""
    print_success "Deployment completed successfully!"
    echo ""
    print_info "Application URL: https://learning.ourotech.my.id"
    print_info "Check logs at: $APP_DIR/storage/logs/laravel.log"
    echo ""
}

# Run main function
main
