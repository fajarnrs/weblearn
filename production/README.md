# Ourotech Learning Platform

Platform dokumentasi dan knowledge sharing berbasis Laravel & Filament.

## 🚀 Features

- 📚 Documentation management with categories
- ✍️ Rich text editor with syntax highlighting
- 🔐 Two-Factor Authentication (2FA)
- 👥 Role-based access control (Administrator, Pelaksana)
- 📝 DOCX to HTML converter
- 🎨 Modern UI with Tailwind CSS
- 📊 View tracking analytics
- 🔍 Search & filter capabilities

## 📋 Requirements

### For Docker Deployment
- Docker Engine 20.10+
- Docker Compose 2.0+
- 2GB RAM minimum (4GB recommended)
- 10GB disk space

### For Bare Metal Deployment
- PHP 8.3+
- Nginx or Apache
- MySQL 8.0+ or MariaDB 10.3+
- Composer 2.x
- Node.js 20+ & NPM

## 🐳 Quick Start with Docker

```bash
# Clone repository
git clone https://github.com/yourusername/ourotech.git
cd ourotech

# Copy environment file
cp .env.example .env

# Edit .env with your configuration
nano .env

# Start with Docker Compose
cd production/docker
docker-compose up -d

# Run initial setup
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed
docker-compose exec app php artisan storage:link

# Access application
# http://localhost or https://your-domain.com
```

## 📦 Installation Methods

### Method 1: Docker Compose (Recommended)
See [production/docs/INSTALL_DOCKER.md](production/docs/INSTALL_DOCKER.md)

### Method 2: Bare Metal
See [production/docs/INSTALL_BAREMETAL.md](production/docs/INSTALL_BAREMETAL.md)

### Method 3: Docker Only (No Compose)
See [production/docs/INSTALL_DOCKER_MANUAL.md](production/docs/INSTALL_DOCKER_MANUAL.md)

## 🔧 Configuration

### Environment Variables

Key environment variables to configure:

```bash
APP_NAME="Ourotech Learning"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://learning.ourotech.my.id

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=ourotech_db
DB_USERNAME=ourotech_user
DB_PASSWORD=your_secure_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
```

## 👤 Default Credentials

After seeding:
- **Email:** admin@ourotech.my.id
- **Password:** password

**⚠️ CHANGE IMMEDIATELY IN PRODUCTION!**

## 📚 Documentation

- [Docker Installation](production/docs/INSTALL_DOCKER.md)
- [Bare Metal Installation](production/docs/INSTALL_BAREMETAL.md)
- [Configuration Guide](production/docs/CONFIGURATION.md)
- [Deployment Guide](production/docs/DEPLOYMENT.md)
- [Troubleshooting](production/docs/TROUBLESHOOTING.md)

## 🏗️ Project Structure

```
ourotech/
├── app/                    # Application code
├── config/                 # Configuration files
├── database/              # Migrations & seeders
├── public/                # Web root
├── resources/             # Views, CSS, JS
├── routes/                # Route definitions
├── production/            # Production deployment files
│   ├── docker/           # Docker configurations
│   ├── scripts/          # Deployment scripts
│   └── docs/             # Documentation
└── storage/               # File storage
```

## 🔒 Security

- 2FA authentication available
- Role-based permissions
- CSRF protection
- SQL injection prevention
- XSS protection
- HTTPS enforced in production

## 📝 License

This project is proprietary software owned by Ourotech.

## 🤝 Support

For support, email: support@ourotech.my.id

## 🎯 Roadmap

- [ ] API documentation
- [ ] Mobile responsive improvements
- [ ] Advanced search with Elasticsearch
- [ ] Real-time collaboration
- [ ] Export to PDF
- [ ] Multi-language support

---

Built with ❤️ by Ourotech Team
