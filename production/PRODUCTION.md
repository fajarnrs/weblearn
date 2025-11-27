# 📦 Production Deployment Package

This folder contains everything needed for production deployment of Ourotech Learning Platform.

## 📁 Structure

```
production/
├── README.md              # Main documentation
├── QUICKSTART.md          # Quick start guide
├── .gitignore            # Git ignore rules
├── docker/               # Docker deployment files
│   ├── docker-compose.yml    # Docker Compose configuration
│   ├── Dockerfile            # Application container image
│   ├── .env.example          # Environment template
│   ├── nginx/                # Nginx web server config
│   │   ├── nginx.conf        # Main Nginx config
│   │   └── conf.d/           # Virtual host configs
│   │       └── default.conf  # Default site config
│   ├── php/                  # PHP configuration
│   │   ├── php.ini           # PHP settings
│   │   └── opcache.ini       # OPcache optimization
│   └── mysql/                # MySQL configuration
│       └── my.cnf            # MySQL optimization
├── docs/                 # Documentation
│   ├── INSTALL_DOCKER.md     # Docker installation guide
│   └── INSTALL_BAREMETAL.md  # Bare metal installation guide
└── scripts/              # Automation scripts
    └── deploy.sh             # Deployment automation script
```

## 🚀 Quick Deploy

### Option 1: Docker (Recommended)

```bash
cd production/docker
cp .env.example .env
nano .env
docker-compose up -d
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
```

### Option 2: Bare Metal

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan key:generate
php artisan migrate --seed
sudo ./production/scripts/deploy.sh
```

## 📚 Documentation

- **[Main README](README.md)** - Complete overview and features
- **[Quick Start](QUICKSTART.md)** - Fast deployment guide
- **[Docker Guide](docs/INSTALL_DOCKER.md)** - Detailed Docker installation
- **[Bare Metal Guide](docs/INSTALL_BAREMETAL.md)** - Traditional server installation

## 🐳 Docker Components

### Services Included
- **nginx** - Web server (Alpine Linux)
- **app** - PHP 8.3-FPM application
- **mysql** - MySQL 8.0 database
- **redis** - Redis cache (optional)
- **adminer** - Database management UI (dev only)

### Ports
- `80` - HTTP
- `443` - HTTPS
- `3306` - MySQL (internal)
- `6379` - Redis (internal)
- `8080` - Adminer (dev profile only)

## 🔧 Configuration Files

### Docker
- `docker-compose.yml` - Container orchestration
- `Dockerfile` - PHP-FPM image with extensions
- `nginx/nginx.conf` - Web server configuration
- `php/php.ini` - PHP runtime settings
- `mysql/my.cnf` - Database optimization

### Scripts
- `deploy.sh` - Automated deployment for bare metal
  - Backs up database and files
  - Pulls latest code
  - Updates dependencies
  - Runs migrations
  - Optimizes application
  - Restarts services

## 🔒 Security Features

- HTTPS/SSL ready configuration
- Secure headers (X-Frame-Options, X-XSS-Protection)
- Environment-based secrets
- OPcache enabled for production
- Session security hardened
- File upload limits configured

## 📦 What's Included

✅ Complete Docker stack
✅ Nginx with optimization
✅ PHP 8.3-FPM with all extensions
✅ MySQL with performance tuning
✅ Redis caching support
✅ SSL/HTTPS configuration
✅ Automated deployment script
✅ Comprehensive documentation
✅ Development tools (Adminer)

## 🎯 Production Ready

This package is ready for:
- Development environments
- Staging servers
- Production deployments
- CI/CD pipelines
- Container orchestration (K8s, Docker Swarm)

## 📝 Environment Variables

Key variables to configure in `.env`:

```env
APP_URL=https://your-domain.com
DB_PASSWORD=secure_password
DB_ROOT_PASSWORD=secure_root_password
MAIL_HOST=smtp.gmail.com
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=app-password
```

## 🔄 Update Process

### Docker
```bash
git pull
docker-compose build --no-cache
docker-compose up -d
docker-compose exec app php artisan migrate --force
```

### Bare Metal
```bash
sudo ./production/scripts/deploy.sh
```

## 📞 Support

For deployment assistance:
- Email: support@ourotech.my.id
- Issues: GitHub Issues
- Docs: `/production/docs/`

## 🎓 For Developers

### Building Custom Image
```bash
docker build -f production/docker/Dockerfile -t ourotech:latest .
```

### Running Tests
```bash
docker-compose exec app php artisan test
```

### Database Backup
```bash
docker-compose exec mysql mysqldump -u root -p ourotech_db > backup.sql
```

## 📜 License

Proprietary - Ourotech © 2025

---

**Ready to deploy?** Start with [QUICKSTART.md](QUICKSTART.md)
