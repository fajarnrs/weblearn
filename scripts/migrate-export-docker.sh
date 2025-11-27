#!/bin/bash

#######################################
# Ourotech Migration Export Script (Docker Version)
# Exports database, files, and configs for Docker Compose deployment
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
EXPORT_DIR="/tmp/ourotech-docker-export-$(date +%Y%m%d-%H%M%S)"
BACKUP_NAME="ourotech-docker-$(date +%Y%m%d-%H%M%S)"

echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║  Ourotech Docker Migration Export     ║${NC}"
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
echo -e "\n${YELLOW}[1/5] Exporting database...${NC}"
mysqldump -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > "$EXPORT_DIR/database.sql"
echo -e "${GREEN}✓ Database exported: $(du -h "$EXPORT_DIR/database.sql" | cut -f1)${NC}"

# Step 2: Export storage files
echo -e "\n${YELLOW}[2/5] Exporting storage files...${NC}"
cd "$PROJECT_DIR"
tar -czf "$EXPORT_DIR/storage.tar.gz" storage/app/public --exclude='storage/logs/*' --exclude='storage/framework/cache/*' --exclude='storage/framework/sessions/*' --exclude='storage/framework/views/*' 2>/dev/null || true
if [ -f "$EXPORT_DIR/storage.tar.gz" ]; then
    echo -e "${GREEN}✓ Storage exported: $(du -h "$EXPORT_DIR/storage.tar.gz" | cut -f1)${NC}"
fi

# Step 3: Copy application files (exclude node_modules, vendor, git)
echo -e "\n${YELLOW}[3/5] Copying application files...${NC}"
rsync -a --exclude='node_modules' --exclude='vendor' --exclude='.git' \
    --exclude='storage/logs/*' --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' --exclude='storage/framework/views/*' \
    --exclude='public/storage' \
    "$PROJECT_DIR/" "$EXPORT_DIR/app/"
echo -e "${GREEN}✓ Application files copied${NC}"

# Step 4: Create Docker Compose configuration
echo -e "\n${YELLOW}[4/5] Creating Docker Compose configuration...${NC}"

# Create docker-compose.yml
cat > "$EXPORT_DIR/docker-compose.yml" << 'DOCKER_COMPOSE'
version: '3.8'

services:
  nginx:
    image: nginx:alpine
    container_name: ourotech_nginx
    restart: unless-stopped
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./app:/var/www/html:ro
      - ./nginx/nginx.conf:/etc/nginx/nginx.conf:ro
      - ./nginx/conf.d:/etc/nginx/conf.d:ro
      - ./ssl:/etc/nginx/ssl:ro
      - nginx_logs:/var/log/nginx
    depends_on:
      - app
    networks:
      - ourotech_network

  app:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: ourotech_app
    restart: unless-stopped
    working_dir: /var/www/html
    volumes:
      - ./app:/var/www/html
      - ./php/php.ini:/usr/local/etc/php/conf.d/custom.ini:ro
      - ./php/opcache.ini:/usr/local/etc/php/conf.d/opcache.ini:ro
    depends_on:
      mysql:
        condition: service_healthy
      redis:
        condition: service_started
    networks:
      - ourotech_network
    environment:
      - DB_HOST=mysql
      - DB_PORT=3306
      - REDIS_HOST=redis
      - REDIS_PORT=6379

  mysql:
    image: mysql:8.0
    container_name: ourotech_mysql
    restart: unless-stopped
    ports:
      - "3306:3306"
    environment:
      MYSQL_ROOT_PASSWORD: ${MYSQL_ROOT_PASSWORD:-secret_root_pass}
      MYSQL_DATABASE: ${MYSQL_DATABASE:-ourotech_db}
      MYSQL_USER: ${MYSQL_USER:-ourotech_user}
      MYSQL_PASSWORD: ${MYSQL_PASSWORD:-secret_pass}
    volumes:
      - mysql_data:/var/lib/mysql
      - ./mysql/my.cnf:/etc/mysql/conf.d/custom.cnf:ro
      - ./database.sql:/docker-entrypoint-initdb.d/database.sql:ro
    networks:
      - ourotech_network
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      timeout: 5s
      retries: 10
      interval: 10s

  redis:
    image: redis:7-alpine
    container_name: ourotech_redis
    restart: unless-stopped
    ports:
      - "6379:6379"
    volumes:
      - redis_data:/data
    networks:
      - ourotech_network
    command: redis-server --appendonly yes

  queue:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: ourotech_queue
    restart: unless-stopped
    working_dir: /var/www/html
    volumes:
      - ./app:/var/www/html
    depends_on:
      - mysql
      - redis
    networks:
      - ourotech_network
    command: php artisan queue:work --sleep=3 --tries=3 --max-time=3600

  scheduler:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: ourotech_scheduler
    restart: unless-stopped
    working_dir: /var/www/html
    volumes:
      - ./app:/var/www/html
    depends_on:
      - mysql
      - redis
    networks:
      - ourotech_network
    command: >
      sh -c "while true; do
        php artisan schedule:run --verbose --no-interaction &
        sleep 60
      done"

volumes:
  mysql_data:
    driver: local
  redis_data:
    driver: local
  nginx_logs:
    driver: local

networks:
  ourotech_network:
    driver: bridge
DOCKER_COMPOSE

# Create Dockerfile
cat > "$EXPORT_DIR/Dockerfile" << 'DOCKERFILE'
FROM php:8.3-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    icu-dev \
    libxml2-dev \
    oniguruma-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libwebp-dev

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl \
    soap \
    opcache

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install Node.js 20
RUN apk add --no-cache nodejs npm

# Set working directory
WORKDIR /var/www/html

# Copy application
COPY app/ /var/www/html/

# Install dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm install \
    && npm run build \
    && php artisan storage:link || true

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 9000
EXPOSE 9000

CMD ["php-fpm"]
DOCKERFILE

# Create Nginx configuration
mkdir -p "$EXPORT_DIR/nginx/conf.d"

cat > "$EXPORT_DIR/nginx/nginx.conf" << 'NGINX_CONF'
user nginx;
worker_processes auto;
error_log /var/log/nginx/error.log warn;
pid /var/run/nginx.pid;

events {
    worker_connections 1024;
    use epoll;
}

http {
    include /etc/nginx/mime.types;
    default_type application/octet-stream;

    log_format main '$remote_addr - $remote_user [$time_local] "$request" '
                    '$status $body_bytes_sent "$http_referer" '
                    '"$http_user_agent" "$http_x_forwarded_for"';

    access_log /var/log/nginx/access.log main;

    sendfile on;
    tcp_nopush on;
    tcp_nodelay on;
    keepalive_timeout 65;
    types_hash_max_size 2048;
    client_max_body_size 50M;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_comp_level 6;
    gzip_types text/plain text/css text/xml text/javascript application/json application/javascript application/xml+rss application/rss+xml font/truetype font/opentype application/vnd.ms-fontobject image/svg+xml;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;

    include /etc/nginx/conf.d/*.conf;
}
NGINX_CONF

cat > "$EXPORT_DIR/nginx/conf.d/default.conf" << 'NGINX_DEFAULT'
server {
    listen 80;
    server_name _;
    root /var/www/html/public;

    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass app:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|woff|woff2|ttf|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    location ~ /\.(env|git) {
        deny all;
        return 404;
    }
}
NGINX_DEFAULT

# Create PHP configuration
mkdir -p "$EXPORT_DIR/php"

cat > "$EXPORT_DIR/php/php.ini" << 'PHP_INI'
memory_limit = 256M
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
max_input_time = 300
date.timezone = Asia/Jakarta

expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

session.cookie_secure = 1
session.cookie_httponly = 1
session.use_strict_mode = 1
session.gc_maxlifetime = 1440
PHP_INI

cat > "$EXPORT_DIR/php/opcache.ini" << 'OPCACHE_INI'
[opcache]
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=10000
opcache.validate_timestamps=0
opcache.save_comments=1
opcache.fast_shutdown=1
OPCACHE_INI

# Create MySQL configuration
mkdir -p "$EXPORT_DIR/mysql"

cat > "$EXPORT_DIR/mysql/my.cnf" << 'MYSQL_CNF'
[mysqld]
character-set-server=utf8mb4
collation-server=utf8mb4_unicode_ci
max_connections=200
max_allowed_packet=50M
innodb_buffer_pool_size=256M
innodb_log_file_size=64M
innodb_flush_method=O_DIRECT
innodb_file_per_table=1

slow_query_log=1
slow_query_log_file=/var/log/mysql/slow-query.log
long_query_time=2

[client]
default-character-set=utf8mb4
MYSQL_CNF

# Create .env.docker template
cat > "$EXPORT_DIR/.env.docker" << 'ENV_DOCKER'
APP_NAME="Ourotech Learning"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=info

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=ourotech_db
DB_USERNAME=ourotech_user
DB_PASSWORD=secret_pass

SESSION_DRIVER=redis
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=redis

CACHE_STORE=redis
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
ENV_DOCKER

# Copy original .env
cp "$PROJECT_DIR/.env" "$EXPORT_DIR/.env.backup"

echo -e "${GREEN}✓ Docker configuration created${NC}"

# Step 5: Create deployment script
echo -e "\n${YELLOW}[5/5] Creating deployment script...${NC}"

cat > "$EXPORT_DIR/deploy.sh" << 'DEPLOY_SCRIPT'
#!/bin/bash

set -e

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

echo -e "${BLUE}╔════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║   Ourotech Docker Deployment Script   ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════╝${NC}"
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo -e "${YELLOW}Installing Docker...${NC}"
    curl -fsSL https://get.docker.com -o get-docker.sh
    sh get-docker.sh
    rm get-docker.sh
    systemctl enable docker
    systemctl start docker
    echo -e "${GREEN}✓ Docker installed${NC}"
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo -e "${YELLOW}Installing Docker Compose...${NC}"
    curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
    chmod +x /usr/local/bin/docker-compose
    echo -e "${GREEN}✓ Docker Compose installed${NC}"
fi

echo -e "${GREEN}✓ Docker and Docker Compose are ready${NC}"
echo ""

# Configure environment
if [ ! -f .env ]; then
    echo -e "${YELLOW}Configuring environment...${NC}"
    
    read -p "Enter your domain (e.g., learning.yourdomain.com) [localhost]: " APP_DOMAIN
    APP_DOMAIN=${APP_DOMAIN:-localhost}
    
    read -p "Enter MySQL root password: " -s MYSQL_ROOT_PASSWORD
    echo ""
    
    read -p "Enter MySQL database name [ourotech_db]: " MYSQL_DATABASE
    MYSQL_DATABASE=${MYSQL_DATABASE:-ourotech_db}
    
    read -p "Enter MySQL username [ourotech_user]: " MYSQL_USER
    MYSQL_USER=${MYSQL_USER:-ourotech_user}
    
    read -p "Enter MySQL password: " -s MYSQL_PASSWORD
    echo ""
    
    # Create .env
    cp .env.docker .env
    
    # Update values
    sed -i "s|APP_URL=.*|APP_URL=https://$APP_DOMAIN|" .env
    sed -i "s|DB_DATABASE=.*|DB_DATABASE=$MYSQL_DATABASE|" .env
    sed -i "s|DB_USERNAME=.*|DB_USERNAME=$MYSQL_USER|" .env
    sed -i "s|DB_PASSWORD=.*|DB_PASSWORD=$MYSQL_PASSWORD|" .env
    
    # Generate APP_KEY
    docker run --rm -v "$PWD/app:/var/www/html" php:8.3-cli php /var/www/html/artisan key:generate --force
    
    # Create docker-compose .env
    cat > .env.compose << ENV
MYSQL_ROOT_PASSWORD=$MYSQL_ROOT_PASSWORD
MYSQL_DATABASE=$MYSQL_DATABASE
MYSQL_USER=$MYSQL_USER
MYSQL_PASSWORD=$MYSQL_PASSWORD
ENV
    
    echo -e "${GREEN}✓ Environment configured${NC}"
fi

# Restore storage
if [ -f storage.tar.gz ]; then
    echo -e "${YELLOW}Restoring storage files...${NC}"
    tar -xzf storage.tar.gz -C app/
    echo -e "${GREEN}✓ Storage restored${NC}"
fi

# Build and start containers
echo -e "\n${YELLOW}Building and starting Docker containers...${NC}"
docker-compose --env-file .env.compose up -d --build

# Wait for MySQL to be ready
echo -e "${YELLOW}Waiting for MySQL to be ready...${NC}"
sleep 10

# Run migrations and optimizations
echo -e "${YELLOW}Running migrations and optimizations...${NC}"
docker-compose exec -T app php artisan migrate --force
docker-compose exec -T app php artisan config:cache
docker-compose exec -T app php artisan route:cache
docker-compose exec -T app php artisan view:cache

echo ""
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║   Deployment Completed Successfully!   ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}Application Status:${NC}"
docker-compose ps
echo ""
echo -e "${BLUE}Access your application at:${NC}"
echo -e "${YELLOW}http://localhost${NC} (or your configured domain)"
echo ""
echo -e "${BLUE}Useful commands:${NC}"
echo -e "View logs:        ${YELLOW}docker-compose logs -f${NC}"
echo -e "Restart:          ${YELLOW}docker-compose restart${NC}"
echo -e "Stop:             ${YELLOW}docker-compose down${NC}"
echo -e "Database backup:  ${YELLOW}docker-compose exec mysql mysqldump -u root -p ourotech_db > backup.sql${NC}"
echo ""
echo -e "${RED}Default admin credentials:${NC}"
echo -e "Email: admin@example.com"
echo -e "Password: password"
echo -e "${RED}⚠ CHANGE IMMEDIATELY!${NC}"
DEPLOY_SCRIPT

chmod +x "$EXPORT_DIR/deploy.sh"

# Create README
cat > "$EXPORT_DIR/README.md" << 'README'
# Ourotech Docker Migration Package

## 📦 Package Contents

- `docker-compose.yml` - Multi-container orchestration
- `Dockerfile` - PHP 8.3-FPM application image
- `nginx/` - Nginx web server configuration
- `php/` - PHP runtime configuration
- `mysql/` - MySQL database configuration
- `app/` - Laravel application files
- `database.sql` - Database dump
- `storage.tar.gz` - Storage files backup
- `.env.docker` - Environment template
- `deploy.sh` - One-command deployment script

## 🚀 Quick Start

### Prerequisites
- Ubuntu 20.04+ or Debian 11+
- 2GB+ RAM
- 20GB+ disk space
- Domain pointed to server IP (optional)

### Deployment

1. **Transfer package to server:**
   ```bash
   scp ourotech-docker-*.tar.gz user@server:/tmp/
   ```

2. **Extract package:**
   ```bash
   cd /tmp
   tar -xzf ourotech-docker-*.tar.gz
   cd ourotech-docker-export-*
   ```

3. **Run deployment (installs everything):**
   ```bash
   sudo bash deploy.sh
   ```

4. **Follow prompts to configure:**
   - Domain name
   - MySQL credentials
   - Database name

Done! Application will be running on http://localhost

## 🔧 Docker Services

- **nginx** - Web server (ports 80, 443)
- **app** - PHP 8.3-FPM application
- **mysql** - MySQL 8.0 database (port 3306)
- **redis** - Redis cache (port 6379)
- **queue** - Laravel queue worker
- **scheduler** - Laravel scheduler (cron)

## 📋 Management Commands

**View all containers:**
```bash
docker-compose ps
```

**View logs:**
```bash
docker-compose logs -f
docker-compose logs -f app
docker-compose logs -f nginx
```

**Restart services:**
```bash
docker-compose restart
docker-compose restart app
```

**Stop all containers:**
```bash
docker-compose down
```

**Start containers:**
```bash
docker-compose up -d
```

**Rebuild containers:**
```bash
docker-compose up -d --build
```

**Execute artisan commands:**
```bash
docker-compose exec app php artisan migrate
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan queue:work
```

**Access container shell:**
```bash
docker-compose exec app sh
docker-compose exec mysql bash
```

## 💾 Backup & Restore

**Backup database:**
```bash
docker-compose exec mysql mysqldump -u root -p ourotech_db > backup-$(date +%Y%m%d).sql
```

**Restore database:**
```bash
docker-compose exec -T mysql mysql -u root -p ourotech_db < backup.sql
```

**Backup storage:**
```bash
docker-compose exec app tar -czf - storage/app/public > storage-backup-$(date +%Y%m%d).tar.gz
```

**Backup volumes:**
```bash
docker run --rm -v ourotech-docker-export-*_mysql_data:/data -v $(pwd):/backup alpine tar czf /backup/mysql-data.tar.gz -C /data .
```

## 🔐 SSL Setup (Production)

1. **Install Certbot in nginx container:**
   ```bash
   docker-compose exec nginx apk add certbot certbot-nginx
   ```

2. **Get certificate:**
   ```bash
   docker-compose exec nginx certbot --nginx -d yourdomain.com
   ```

Or use external reverse proxy like Nginx Proxy Manager or Traefik.

## 🐛 Troubleshooting

**Container won't start:**
```bash
docker-compose logs app
docker-compose logs nginx
```

**Permission errors:**
```bash
docker-compose exec app chown -R www-data:www-data /var/www/html
docker-compose exec app chmod -R 775 storage bootstrap/cache
```

**Database connection error:**
- Check `.env` has correct DB_HOST=mysql
- Ensure MySQL container is healthy: `docker-compose ps`
- Wait 30 seconds for MySQL to initialize

**502 Gateway Error:**
- Check app container is running: `docker-compose ps`
- Check PHP-FPM logs: `docker-compose logs app`
- Restart app: `docker-compose restart app`

**Clear all caches:**
```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
```

## 🔄 Updates

**Update application code:**
```bash
cd app
git pull
docker-compose exec app composer install --no-dev
docker-compose exec app npm install && npm run build
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan config:cache
docker-compose restart app queue scheduler
```

## 🛡️ Security Checklist

- [ ] Change default admin password
- [ ] Update `.env` APP_KEY
- [ ] Set strong database passwords
- [ ] Setup SSL certificate
- [ ] Configure firewall (ufw allow 80,443)
- [ ] Regular backups
- [ ] Keep Docker images updated
- [ ] Monitor logs regularly

## 📊 Performance Tuning

**Scale queue workers:**
```bash
docker-compose up -d --scale queue=3
```

**Monitor resource usage:**
```bash
docker stats
```

**Increase MySQL buffer:**
Edit `mysql/my.cnf` and restart:
```bash
docker-compose restart mysql
```

## 🆘 Support

- Application logs: `storage/logs/laravel.log`
- Nginx logs: `docker-compose logs nginx`
- MySQL logs: `docker-compose logs mysql`
- PHP logs: `docker-compose logs app`

Default credentials:
- Email: admin@example.com
- Password: password
- ⚠️ **CHANGE IMMEDIATELY!**
README

echo -e "${GREEN}✓ Deployment script and README created${NC}"

# Create final archive
echo -e "\n${YELLOW}Creating final archive...${NC}"
cd /tmp
tar -czf "${BACKUP_NAME}.tar.gz" "$(basename "$EXPORT_DIR")"

FINAL_SIZE=$(du -h "${BACKUP_NAME}.tar.gz" | cut -f1)

echo ""
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║   Docker Export Completed!             ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}Export Summary:${NC}"
echo -e "├─ Archive: ${YELLOW}/tmp/${BACKUP_NAME}.tar.gz${NC}"
echo -e "├─ Size: ${YELLOW}$FINAL_SIZE${NC}"
echo -e "├─ Includes: Docker Compose + all configs${NC}"
echo -e "└─ Ready for Docker deployment"
echo ""
echo -e "${BLUE}Deploy on target server:${NC}"
echo -e "1. ${YELLOW}scp /tmp/${BACKUP_NAME}.tar.gz user@server:/tmp/${NC}"
echo -e "2. ${YELLOW}ssh user@server${NC}"
echo -e "3. ${YELLOW}cd /tmp && tar -xzf ${BACKUP_NAME}.tar.gz${NC}"
echo -e "4. ${YELLOW}cd $(basename "$EXPORT_DIR") && sudo bash deploy.sh${NC}"
echo ""
echo -e "${GREEN}✓ One command deployment - Docker handles everything!${NC}"
