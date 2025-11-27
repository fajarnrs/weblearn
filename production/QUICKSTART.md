# 🚀 Quick Start Guide

## Docker Deployment (Recommended)

```bash
cd production/docker
cp .env.example .env
nano .env  # Configure database credentials
docker-compose up -d
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
docker-compose exec app php artisan storage:link
```

Access: http://localhost

## Bare Metal Deployment

```bash
# Prerequisites: PHP 8.3, MySQL, Nginx, Composer, Node.js

cp .env.example .env
nano .env  # Configure database
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan optimize
```

See [docs/INSTALL_BAREMETAL.md](docs/INSTALL_BAREMETAL.md) for complete guide.

## Default Credentials

- Email: admin@ourotech.my.id
- Password: password

⚠️ **CHANGE IMMEDIATELY IN PRODUCTION!**

## Deployment Script

For bare metal updates:

```bash
sudo ./scripts/deploy.sh
```

## Documentation

- [Docker Install Guide](docs/INSTALL_DOCKER.md)
- [Bare Metal Install Guide](docs/INSTALL_BAREMETAL.md)
- [Full README](README.md)

## Support

Email: support@ourotech.my.id
