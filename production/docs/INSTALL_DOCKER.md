# 🐳 Installation Guide - Docker Compose

This guide will help you deploy Ourotech Learning Platform using Docker Compose.

## 📋 Prerequisites

- Docker Engine 20.10 or higher
- Docker Compose 2.0 or higher
- Git
- Domain name (optional, for production)
- 2GB RAM minimum (4GB recommended)
- 10GB disk space

## 🚀 Quick Installation

### Step 1: Clone Repository

```bash
git clone https://github.com/yourusername/ourotech.git
cd ourotech
```

### Step 2: Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Edit configuration
nano .env
```

**Important variables to configure:**

```env
APP_NAME="Ourotech Learning"
APP_URL=https://your-domain.com
DB_PASSWORD=your_secure_password
DB_ROOT_PASSWORD=your_root_password
```

### Step 3: Start Docker Containers

```bash
cd production/docker

# Copy docker environment
cp .env.example .env
nano .env  # Configure database credentials

# Start all services
docker-compose up -d
```

### Step 4: Application Setup

```bash
# Generate application key
docker-compose exec app php artisan key:generate

# Run migrations
docker-compose exec app php artisan migrate --force

# Seed database (creates admin user)
docker-compose exec app php artisan db:seed --force

# Create storage symlink
docker-compose exec app php artisan storage:link

# Clear and cache config
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
docker-compose exec app php artisan view:cache
```

### Step 5: Set Permissions

```bash
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chown -R www-data:www-data /var/www/html/bootstrap/cache
docker-compose exec app chmod -R 775 /var/www/html/storage
docker-compose exec app chmod -R 775 /var/www/html/bootstrap/cache
```

### Step 6: Access Application

Open browser: `http://localhost` or `https://your-domain.com`

**Default credentials:**
- Email: `admin@ourotech.my.id`
- Password: `password`

⚠️ **Change password immediately!**

## 🔧 Configuration

### Custom Domain with SSL

1. **Update Nginx configuration:**

Edit `production/docker/nginx/conf.d/default.conf`:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com;
    
    ssl_certificate /etc/nginx/ssl/fullchain.pem;
    ssl_certificate_key /etc/nginx/ssl/privkey.pem;
    
    # ... rest of config
}
```

2. **Mount SSL certificates:**

Add to `docker-compose.yml` under nginx volumes:

```yaml
- /etc/letsencrypt/live/your-domain:/etc/nginx/ssl:ro
```

3. **Restart Nginx:**

```bash
docker-compose restart nginx
```

### Database Access

**Using Adminer (Development only):**

```bash
# Start with dev profile
docker-compose --profile dev up -d

# Access: http://localhost:8080
# Server: mysql
# Username: ourotech_user
# Password: (from .env)
# Database: ourotech_db
```

**Using MySQL CLI:**

```bash
docker-compose exec mysql mysql -u root -p
```

### Redis Cache

Redis is automatically configured. Test connection:

```bash
docker-compose exec redis redis-cli ping
# Should return: PONG
```

## 📊 Container Management

### View Logs

```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f app
docker-compose logs -f nginx
docker-compose logs -f mysql
```

### Restart Services

```bash
# All services
docker-compose restart

# Specific service
docker-compose restart app
docker-compose restart nginx
```

### Stop Services

```bash
# Stop all
docker-compose stop

# Stop and remove
docker-compose down

# Stop and remove with volumes (⚠️ deletes data)
docker-compose down -v
```

### Check Status

```bash
docker-compose ps
```

## 🔄 Updates & Maintenance

### Update Application

```bash
# Pull latest code
git pull origin main

# Rebuild containers
docker-compose build --no-cache

# Restart with new build
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate --force

# Clear caches
docker-compose exec app php artisan optimize:clear
docker-compose exec app php artisan config:cache
docker-compose exec app php artisan route:cache
```

### Backup Database

```bash
# Create backup
docker-compose exec mysql mysqldump -u root -p ourotech_db > backup_$(date +%Y%m%d).sql

# Restore backup
docker-compose exec -T mysql mysql -u root -p ourotech_db < backup_20250127.sql
```

### Backup Uploads

```bash
# Backup storage
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage/app/public

# Restore
tar -xzf storage_backup_20250127.tar.gz
```

## 🐛 Troubleshooting

### Container won't start

```bash
# Check logs
docker-compose logs app

# Rebuild
docker-compose build --no-cache app
docker-compose up -d
```

### Permission errors

```bash
docker-compose exec app chown -R www-data:www-data /var/www/html/storage
docker-compose exec app chmod -R 775 /var/www/html/storage
```

### Database connection failed

```bash
# Check MySQL is running
docker-compose ps mysql

# Check MySQL logs
docker-compose logs mysql

# Verify credentials in .env match docker-compose.yml
```

### 502 Bad Gateway

```bash
# Check PHP-FPM is running
docker-compose ps app

# Check PHP-FPM logs
docker-compose logs app

# Restart app container
docker-compose restart app
```

## 🔒 Security Checklist

- [ ] Change default database passwords
- [ ] Change admin password
- [ ] Enable SSL/HTTPS
- [ ] Set `APP_DEBUG=false`
- [ ] Configure firewall (allow only 80, 443)
- [ ] Regular backups scheduled
- [ ] Keep Docker images updated
- [ ] Monitor logs regularly

## 📞 Support

For issues, contact: support@ourotech.my.id

## 📚 Additional Resources

- [Bare Metal Installation](INSTALL_BAREMETAL.md)
- [Configuration Guide](CONFIGURATION.md)
- [Deployment Best Practices](DEPLOYMENT.md)
- [Troubleshooting Guide](TROUBLESHOOTING.md)
