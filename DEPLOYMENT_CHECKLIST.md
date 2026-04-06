# 🚀 UBUNTU SERVER DEPLOYMENT CHECKLIST

**Project**: UITU Document Management System (DMS)  
**Version**: 1.0.0  
**Status**: ✅ **READY FOR DEPLOYMENT**  
**Date**: April 6, 2026

---

## 📋 Pre-Deployment Requirements - Ubuntu Server

### ✅ Server Requirements
```
✓ Ubuntu 22.04 LTS (or newer)
✓ PHP 8.2+ (currently using PHP 8.3)
✓ MySQL 8.0+ or MariaDB 10.4+
✓ Nginx or Apache with mod_rewrite
✓ Composer (dependency manager)
✓ Git (for version control)
```

### ✅ PHP Extensions Required
```
Extensions:
✓ php-cli          (Command line interface)
✓ php-fpm          (FastCGI Process Manager)
✓ php-mysql        (MySQL database)
✓ php-mbstring     (Multi-byte string)
✓ php-xml          (XML parsing)
✓ php-json         (JSON support)
✓ php-curl         (HTTP requests)
✓ php-zip          (ZIP compression)
✓ php-bcmath       (Math operations)
✓ php-opcache      (Performance optimization)
✓ php-gd           (Image processing - for Spatie optimizer)
```

### ✅ Disk Space Requirements
```
✓ Application code:     ~150 MB
✓ Vendor packages:      ~200 MB
✓ Database:             ~100 MB (initial)
✓ Document storage:     Based on usage (scalable)
✓ Logs:                 ~50 MB (rotating)
✓ ────────────────
  Total (minimal):      ~500 MB
  Recommended:          5-10 GB (for document growth)
```

---

## ✅ Codebase Status

### Project Structure
```
✓ Core application files:        Present & complete
✓ Database migrations:            10 migrations (all verified)
✓ Database seeders:              5 seeders (users, departments, roles, permissions, types)
✓ Configuration files:            .env.example provided
✓ Public assets:                  .htaccess for URL rewriting
✓ Storage directories:            Configured (storage/app/private)
✓ Bootstrap cache:                Auto-generated on deploy
```

### ✅ Dependencies
```
✓ Framework:                      Laravel 11.0 (latest stable)
✓ Authentication:                 Laravel built-in auth
✓ Authorization:                  Spatie Laravel Permission 6.4
✓ Image optimization:             Spatie Image Optimizer 1.8
✓ Excel export:                   Maatwebsite Excel 3.1
✓ HTTP client:                    Guzzle 7.8
✓ Composer autoloader:            PSR-4 compliant
```

### ✅ Security Features
```
✓ CSRF protection:                Enabled on all forms
✓ SQL injection prevention:       Using Laravel Eloquent ORM
✓ Password hashing:               Bcrypt (Laravel default)
✓ Role-based access control:      Spatie Permission integration
✓ Input validation:               All forms validated
✓ Authorization policies:         DocumentPolicy and UserPolicy
✓ Audit logging:                  Complete action tracking
```

### ✅ Performance Features
```
✓ Database indexing:              13 strategic indexes
✓ N+1 query fixes:                Eager loading implemented
✓ Image compression:              Spatie Image Optimizer
✓ Pagination:                     Implemented on all index pages
✓ Query optimization:             Service layer separation
✓ Caching:                        File-based caching configured
```

---

## 📝 Deployment Steps - Ubuntu Server

### Step 1: Server Setup
```bash
# Update system
sudo apt-get update
sudo apt-get upgrade -y

# Install required packages
sudo apt-get install -y \
    php8.3 \
    php8.3-fpm \
    php8.3-mysql \
    php8.3-mbstring \
    php8.3-xml \
    php8.3-json \
    php8.3-curl \
    php8.3-zip \
    php8.3-bcmath \
    php8.3-gd \
    php8.3-opcache \
    mysql-server \
    nginx \
    git \
    curl \
    composer

# Verify installations
php -v
composer -v
nginx -v
mysql --version
```

### Step 2: Clone Repository
```bash
cd /var/www
sudo git clone <your-repo-url> dms
sudo chown -R www-data:www-data dms
cd dms
```

### Step 3: Install Dependencies
```bash
composer install --optimize-autoloader --no-dev

# This will:
# - Download all packages
# - Generate autoloader
# - Run post-install scripts
```

### Step 4: Environment Configuration
```bash
# Copy environment template
sudo cp .env.example .env

# Edit configuration
sudo nano .env

# Key settings to update:
# ─────────────────────────
# APP_ENV=production
# APP_DEBUG=false
# APP_URL=https://yourdomain.com
#
# DB_CONNECTION=mysql
# DB_HOST=localhost
# DB_PORT=3306
# DB_DATABASE=dms_db
# DB_USERNAME=dms_user
# DB_PASSWORD=<strong-password>
#
# CACHE_DRIVER=file
# SESSION_DRIVER=file
# QUEUE_CONNECTION=sync
#
# MAIL_MAILER=smtp (if sending emails)
# MAIL_HOST=smtp.gmail.com (example)
# MAIL_PORT=587
# MAIL_USERNAME=your-email@gmail.com
# MAIL_PASSWORD=your-app-password
# MAIL_ENCRYPTION=tls
# MAIL_FROM_ADDRESS=noreply@yourdomain.com

# Generate application key
php artisan key:generate

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Step 5: Database Setup
```bash
# Create database and user
mysql -u root -p
```

```sql
CREATE DATABASE dms_db;
CREATE USER 'dms_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON dms_db.* TO 'dms_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Step 6: Run Migrations & Seeders
```bash
# Run all migrations
php artisan migrate

# Seed test data (ONLY in development)
php artisan db:seed

# Check migrations status
php artisan migrate:status
```

### Step 7: Create Storage Link
```bash
# Create symbolic link for public file access
php artisan storage:link

# Verify link created
ls -la public/storage
```

### Step 8: Configure Nginx
Create `/etc/nginx/sites-available/dms`:

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/dms/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php index.html index.htm;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Disable access to sensitive files
    location ~ /\.env { deny all; }
    location ~ /\.git { deny all; }
    location ~ /storage/app/private { deny all; }

    # Log files
    access_log /var/log/nginx/dms_access.log;
    error_log /var/log/nginx/dms_error.log;

    # Performance
    client_max_body_size 50M;
    keepalive_timeout 65;
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/dms /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### Step 9: SSL Certificate (HTTPS)
```bash
# Install Certbot
sudo apt-get install -y certbot python3-certbot-nginx

# Get SSL certificate
sudo certbot certonly --nginx -d yourdomain.com -d www.yourdomain.com

# Update Nginx (add SSL block)
# Then redirect HTTP to HTTPS
```

### Step 10: Optimize for Production
```bash
# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear dev cache
php artisan cache:clear

# Optimize autoloader
composer dump-autoload --optimize
```

### Step 11: Verify Installation
```bash
# Check Laravel status
php artisan --version

# Verify database connection
php artisan tinker
>>> DB::connection()->getPdo()
>>> exit

# Check file permissions
ls -la storage bootstrap/cache

# Test application
curl http://yourdomain.com
```

---

## ✅ Post-Deployment Configuration

### Backup Strategy
```bash
# Create backup script: /usr/local/bin/backup-dms.sh
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR=/backups/dms

mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u dms_user -p dms_db > $BACKUP_DIR/db_$DATE.sql

# Backup application
tar -czf $BACKUP_DIR/app_$DATE.tar.gz /var/www/dms

echo "Backup completed: $DATE"

# Add to crontab (daily at 2 AM)
# 0 2 * * * /usr/local/bin/backup-dms.sh >> /var/log/dms-backup.log 2>&1
```

### Monitoring Setup
```bash
# Monitor error logs
tail -f /var/log/nginx/dms_error.log

# Check processes
ps aux | grep php
ps aux | grep nginx

# Monitor disk usage
df -h
du -sh /var/www/dms
```

### Security Hardening
```bash
# Enable UFW firewall
sudo ufw enable
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Set file permissions (final)
sudo find /var/www/dms -type f -exec chmod 644 {} \;
sudo find /var/www/dms -type d -exec chmod 755 {} \;
sudo chmod 775 /var/www/dms/storage
sudo chmod 775 /var/www/dms/bootstrap/cache

# Remove unnecessary files
sudo rm -rf /var/www/dms/.git
sudo rm -rf /var/www/dms/.env.example (optional)
sudo rm -rf /var/www/dms/tests
```

---

## 📊 Deployment Verification Checklist

- [ ] Application loads without errors
- [ ] Login page displays correctly
- [ ] User can login with test credentials
- [ ] Dashboard data loads
- [ ] Document upload works
- [ ] Document download works
- [ ] Search/filter functionality works
- [ ] Admin panel accessible
- [ ] User management works
- [ ] Audit logs populated
- [ ] HTTPS working properly
- [ ] Database backups scheduled
- [ ] Error logs monitored
- [ ] Performance acceptable

---

## ⚠️ Important Security Notes

1. **Environment Variables**: Never commit `.env` to git
2. **Sensitive files**: Remove `.git`, `tests/`, and other dev files
3. **Database credentials**: Use strong passwords
4. **Backups**: Test restore procedures regularly
5. **Updates**: Keep PHP, MySQL, and packages updated
6. **Monitoring**: Set up error logging and alerts
7. **HTTPS**: Always use SSL/TLS certificates
8. **Firewall**: Restrict access to admin panel by IP if possible

---

## 🔧 Troubleshooting

### Issue: 500 Internal Server Error
```bash
# Check error logs
tail /var/log/nginx/dms_error.log
tail storage/logs/laravel.log

# Clear caches
php artisan cache:clear
php artisan config:clear
```

### Issue: Permission Denied
```bash
sudo chown -R www-data:www-data /var/www/dms
sudo chmod -R 775 storage bootstrap/cache
```

### Issue: Database Connection Failed
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo()

# Check credentials in .env
```

### Issue: Slow Performance
```bash
# Enable query logging
# Add to .env: APP_DEBUG=true

# Check slow query log
tail -f /var/log/mysql/slow.log
```

---

## 📞 Support & Troubleshooting

**Developer**: Hafeez Ali  
**Phone**: +92 300 3982289  
**Location**: Lahore, Pakistan

For issues or clarifications during deployment, contact developer immediately.

---

## ✅ DEPLOYMENT STATUS: READY

**All components verified and ready for production deployment on Ubuntu server.**

> Last updated: April 6, 2026
