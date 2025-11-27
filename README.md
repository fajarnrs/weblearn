# Ourotech Documentation Portal

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 11">
  <img src="https://img.shields.io/badge/Filament-3.2-FFB54D?style=for-the-badge&logo=filament&logoColor=white" alt="Filament 3">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL 8.0">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

## 📖 Tentang Aplikasi

Ourotech Documentation Portal adalah sistem manajemen dokumentasi berbasis web yang dibangun dengan Laravel 11 dan Filament 3. Aplikasi ini menyediakan platform untuk mengelola artikel, tutorial, dan dokumentasi teknis dengan fitur-fitur modern seperti:

- **Admin Panel Modern** - Dashboard admin dengan Filament 3
- **Rich Text Editor** - Editor konten dengan syntax highlighting untuk code blocks
- **2FA Authentication** - Keamanan berlapis dengan Google Authenticator
- **Role-Based Access Control** - Manajemen hak akses berbasis role
- **Kategori & Tagging** - Organisasi konten yang fleksibel
- **Responsive Design** - Antarmuka yang mobile-friendly

## ✨ Fitur Utama

- 📝 **Manajemen Artikel** - CRUD lengkap untuk artikel dan dokumentasi
- 🎨 **Syntax Highlighting** - Dukungan untuk 10+ bahasa pemrograman (Prism.js)
- 🔐 **Two-Factor Authentication** - Google Authenticator dengan recovery codes
- 👥 **User Management** - Manajemen user dengan role dan permission
- 🎯 **Kategori Dinamis** - Pengorganisasian konten dengan kategori
- 🔍 **Search & Filter** - Pencarian dan filter konten yang cepat
- 📱 **Mobile Responsive** - Optimized untuk semua ukuran layar
- 🚀 **Production Ready** - Docker & bare metal deployment support

## 🛠️ Tech Stack

- **Backend**: Laravel 11, PHP 8.3
- **Admin Panel**: Filament 3.2
- **Database**: MySQL 8.0
- **Cache**: Redis 7
- **Frontend**: Blade, Tailwind CSS, Alpine.js
- **Authentication**: Laravel Sanctum, Google2FA
- **Authorization**: Spatie Laravel Permission
- **Code Highlighting**: Prism.js

## 📋 Persyaratan Sistem

### Development
- PHP >= 8.3
- Composer >= 2.0
- Node.js >= 20.x
- MySQL >= 8.0 atau PostgreSQL >= 13
- Redis (optional, untuk cache & queue)

### Production
- Ubuntu 22.04/24.04 atau Debian 11/12
- Nginx atau Apache
- SSL Certificate (Let's Encrypt recommended)
- 2GB RAM minimum, 4GB recommended
- 10GB disk space

## 🚀 Quick Start

### Menggunakan Docker (Recommended)

```bash
# Clone repository
git clone https://github.com/yourusername/ourotech.git
cd ourotech/production/docker

# Copy environment file
cp .env.example .env

# Edit .env sesuai kebutuhan
nano .env

# Start containers
docker-compose up -d

# Install dependencies & migrate database
docker-compose exec app php artisan migrate --seed

# Akses aplikasi
http://localhost
```

Dokumentasi lengkap: [INSTALL_DOCKER.md](production/docs/INSTALL_DOCKER.md)

### Instalasi Bare Metal

```bash
# Clone repository
git clone https://github.com/yourusername/ourotech.git
cd ourotech

# Install dependencies
composer install --no-dev --optimize-autoloader
npm ci && npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database & migrate
php artisan migrate --seed

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

Dokumentasi lengkap: [INSTALL_BAREMETAL.md](production/docs/INSTALL_BAREMETAL.md)

## 📚 Dokumentasi

- **[Installation Guide - Docker](production/docs/INSTALL_DOCKER.md)** - Panduan instalasi menggunakan Docker
- **[Installation Guide - Bare Metal](production/docs/INSTALL_BAREMETAL.md)** - Panduan instalasi di server tradisional
- **[Quick Start](production/QUICKSTART.md)** - Panduan cepat untuk deployment
- **[Production Package](production/PRODUCTION.md)** - Detail paket production
- **[Settings Guide](SETTINGS_GUIDE.md)** - Panduan konfigurasi aplikasi
- **[Deployment Guide](DEPLOYMENT.md)** - Panduan deployment

## 🔐 Default Credentials

Setelah instalasi, login menggunakan:

- **Email**: `admin@example.com`
- **Password**: `password`

⚠️ **PENTING**: Segera ubah password default setelah login pertama!

## 🔧 Konfigurasi

### Environment Variables

Edit `.env` file untuk mengkonfigurasi aplikasi:

```env
APP_NAME="Ourotech Documentation"
APP_URL=https://learning.ourotech.my.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ourotech
DB_USERNAME=ourotech_user
DB_PASSWORD=your_secure_password

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

### Two-Factor Authentication

Setup 2FA melalui admin panel:
1. Login ke dashboard admin
2. Klik nama user di pojok kanan atas
3. Pilih "Two Factor Auth"
4. Scan QR code dengan Google Authenticator
5. Enter verification code
6. Simpan recovery codes

## 📦 Production Deployment

Aplikasi ini dilengkapi dengan paket production-ready yang mencakup:

- **Docker Compose** - Multi-container stack (Nginx, PHP-FPM, MySQL, Redis)
- **Optimized Configurations** - PHP OPcache, MySQL tuning, Nginx gzip
- **Automated Deployment** - Script untuk backup, update, dan optimize
- **SSL Support** - Template konfigurasi untuk HTTPS
- **Health Checks** - Container health monitoring
- **Logging** - Centralized logging dengan rotation

Lihat folder `production/` untuk detail lengkap.

## 🔄 Update & Maintenance

### Update Aplikasi

```bash
# Pull latest changes
git pull origin main

# Update dependencies
composer install --no-dev
npm ci && npm run build

# Run migrations
php artisan migrate --force

# Clear & optimize cache
php artisan optimize
php artisan view:cache

# Restart services
sudo systemctl restart php8.3-fpm nginx
```

### Backup Database

```bash
# Manual backup
php artisan db:backup

# Automated backup (via deploy script)
bash production/scripts/deploy.sh
```

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Ourotech Team**
- Website: [https://learning.ourotech.my.id](https://learning.ourotech.my.id)
- GitLab: [https://gitlab.ourotech.my.id](https://gitlab.ourotech.my.id)

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework
- [Filament](https://filamentphp.com) - Admin panel builder
- [Prism.js](https://prismjs.com) - Syntax highlighting
- [Spatie](https://spatie.be) - Laravel packages

---

**Built with ❤️ for learning and documentation**

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
