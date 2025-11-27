# Ourotech - Quick Start Guide

## 🚀 One-Command Installation

Deploy aplikasi Ourotech Laravel dengan satu perintah!

### Prerequisite
- Server: Ubuntu 20.04+ dengan akses root
- Domain: Sudah pointing ke IP server
- Port: 80 dan 443 terbuka

---

## 📦 Step 1: Download & Extract

```bash
# Di server target
cd /tmp
# Upload file ourotech-deploy-full.zip ke server
# atau download dari storage

unzip ourotech-deploy-full.zip
```

---

## ⚡ Step 2: Run One-Click Installer

```bash
cd ourotech/deploy
sudo ./install.sh \
  --zip /tmp/ourotech-deploy-full.zip \
  --domain yourdomain.com
```

**Script akan prompt:**
- MySQL root password
- Password untuk database user 'ourotech'
- Konfirmasi instalasi

**Installer akan otomatis:**
1. ✅ Install Apache, PHP 8.1, MariaDB, Composer, Certbot
2. ✅ Extract aplikasi ke `/var/www/ourotech`
3. ✅ Setup database `ourotech_db`
4. ✅ Generate `.env` dan APP_KEY
5. ✅ Run migrations
6. ✅ Configure Apache vhost
7. ✅ Install SSL certificate (Let's Encrypt)
8. ✅ Start aplikasi

---

## 👤 Step 3: Create Admin User

```bash
cd /var/www/ourotech
sudo -u www-data php artisan make:filament-user
```

Isi:
- Name: Your Name
- Email: admin@yourdomain.com
- Password: (password kuat)

---

## 🎉 Step 4: Access Application

- **Public Website**: https://yourdomain.com
- **Admin Panel**: https://yourdomain.com/admin
- **About Page**: https://yourdomain.com/about

Login dengan credentials yang dibuat di Step 3.

---

## 📝 Step 5: Create Profile (Optional)

Di admin panel:
1. Login ke https://yourdomain.com/admin
2. Klik menu "Profil Site"
3. Klik "New Site Profile"
4. Isi:
   - Nama Lengkap
   - Upload Foto Profil
   - Bio/Tentang
   - Social Media Links (Email, GitHub, LinkedIn, dll)
5. Save

---

## ✅ Verification Checklist

- [ ] Aplikasi bisa diakses via HTTPS
- [ ] Admin panel bisa login
- [ ] Bisa create post baru di admin
- [ ] Post tampil di halaman public
- [ ] About page menampilkan profile
- [ ] Dashboard menampilkan statistik

---

## 🔧 Advanced Options

### Custom Installation Path

```bash
sudo ./install.sh \
  --zip /path/to/zip \
  --domain yourdomain.com \
  --app-dir /custom/path
```

### Skip SSL (HTTP only)

```bash
sudo ./install.sh \
  --zip /path/to/zip \
  --domain yourdomain.com \
  --skip-ssl
```

### Custom Database Credentials

```bash
sudo ./install.sh \
  --zip /path/to/zip \
  --domain yourdomain.com \
  --db-name custom_db \
  --db-user custom_user \
  --db-pass "CustomPass123"
```

---

## 🐛 Troubleshooting

### Check Application Status

```bash
# Check if Apache is running
sudo systemctl status apache2

# Check PHP-FPM
sudo systemctl status php8.1-fpm

# Check MariaDB
sudo systemctl status mariadb
```

### View Logs

```bash
# Application logs
tail -f /var/www/ourotech/storage/logs/laravel.log

# Apache error logs
tail -f /var/log/apache2/ourotech-error.log
```

### Fix Permissions

```bash
sudo chown -R www-data:www-data /var/www/ourotech
sudo chmod -R 775 /var/www/ourotech/storage
sudo chmod -R 775 /var/www/ourotech/bootstrap/cache
```

### Clear Caches

```bash
cd /var/www/ourotech
sudo -u www-data php artisan cache:clear
sudo -u www-data php artisan config:clear
sudo -u www-data php artisan route:clear
sudo -u www-data php artisan view:clear
```

### Test Database Connection

```bash
mysql -u ourotech -p ourotech_db
# Enter password yang dibuat saat instalasi
# Jika berhasil connect, database sudah OK
```

---

## 📚 Next Steps

1. **Customize Design**
   - Edit views di `/var/www/ourotech/resources/views/`
   - Edit CSS di `/var/www/ourotech/resources/css/`

2. **Add Content**
   - Login ke admin panel
   - Create posts di menu "Posts"
   - Update profile di menu "Profil Site"

3. **Setup Backups**
   ```bash
   # Backup database
   mysqldump -u ourotech -p ourotech_db > backup.sql
   
   # Backup uploads
   tar -czf uploads-backup.tar.gz /var/www/ourotech/storage/app/public
   ```

4. **Monitor Application**
   - Setup monitoring (optional)
   - Check logs regularly
   - Update dependencies periodically

---

## 🔐 Security Checklist

- [x] SSL Certificate installed
- [ ] Change default passwords
- [ ] Setup firewall (ufw)
- [ ] Regular backups configured
- [ ] Update system packages regularly
- [ ] Monitor logs for suspicious activity

### Enable Firewall

```bash
sudo ufw allow 'Apache Full'
sudo ufw allow OpenSSH
sudo ufw enable
```

---

## 📞 Need Help?

1. Check logs (Laravel + Apache)
2. Review `/var/www/ourotech/deploy/README-deploy.md`
3. Test individual components (Apache, PHP, DB)
4. Verify DNS and firewall settings

---

**Deployment Time: ~5-10 minutes** ⏱️

**Happy Publishing! 📝**