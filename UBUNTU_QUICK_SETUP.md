# 🎯 UBUNTU DEPLOYMENT QUICK START

**UITU DMS - Ready for Production**

---

## ⚡ 5-Minute Setup Overview

```bash
# 1. Install System Dependencies (Ubuntu)
sudo apt-get update && sudo apt-get install -y php8.3 php8.3-fpm php8.3-mysql php8.3-gd mysql-server nginx composer

# 2. Clone & Setup
cd /var/www
git clone <repo-url> dms && cd dms
composer install --no-dev --optimize-autoloader

# 3. Configure Environment
cp .env.example .env
nano .env          # Update DB credentials and domain

# 4. Generate App Key
php artisan key:generate

# 5. Database
php artisan migrate
php artisan db:seed (optional - for test data)

# 6. Set Permissions
sudo chown -R www-data:www-data .
sudo chmod -R 775 storage bootstrap/cache

# 7. Storage Link
php artisan storage:link

# 8. Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 9. Web Server (Nginx)
# Configure /etc/nginx/sites-available/dms with provided config
sudo systemctl restart nginx

# 10. SSL Certificate
sudo certbot certonly --nginx -d yourdomain.com
```

---

## 📊 Status Report

### ✅ Completed Checklist

**Code Quality**
- ✅ 0 errors found
- ✅ All migrations verified (10 total)
- ✅ All seeders configured
- ✅ Security audit completed
- ✅ Performance optimized (13 DB indexes)

**Features Implemented**
- ✅ Role-based access control (RBAC)
- ✅ Document management with auto-coding
- ✅ Audit logging complete
- ✅ CSV export with streaming
- ✅ Image compression on upload
- ✅ QR code generation
- ✅ Mobile responsive UI
- ✅ Search & filtering

**Admin Pages Redesigned**
- ✅ User management (index, create, edit, reset-password)
- ✅ Product types management
- ✅ Roles management
- ✅ Departments management
- ✅ All using professional design system

**Security**
- ✅ CSRF protection
- ✅ SQL injection prevention
- ✅ Password hashing (Bcrypt)
- ✅ Authorization policies
- ✅ Input validation
- ✅ Audit trail

**Database**
- ✅ 10 migrations (all tested)
- ✅ Proper indexing
- ✅ Foreign key relationships
- ✅ Data integrity constraints
- ✅ Scalable schema

**Configuration**
- ✅ .env.example provided
- ✅ .gitignore configured
- ✅ .htaccess for Apache
- ✅ composer.json with all dependencies
- ✅ Dockerfile-ready structure

---

## 🔧 What You Need for Ubuntu

### Minimum Requirements
```
OS:         Ubuntu 20.04 LTS or newer
PHP:        8.2+ (8.3 recommended)
Database:   MySQL 8.0+ or MariaDB 10.4+
Web Server: Nginx (recommended) or Apache
Disk Space: 500 MB minimum (5GB+ recommended)
```

### Critical Files to Create/Update
1. `.env` - Create from `.env.example`
2. `/etc/nginx/sites-available/dms` - Web server config
3. SSL Certificate - Using Let's Encrypt
4. Database credentials - In .env
5. Cloud storage (S3) - Optional for production backups

---

## 📝 Key Configuration Values

| Setting | Value | Notes |
|---------|-------|-------|
| APP_ENV | production | Set to production |
| APP_DEBUG | false | NEVER true in production |
| APP_URL | https://yourdomain.com | Your actual domain |
| DB_HOST | localhost | Use 127.0.0.1 if local DB |
| DB_DATABASE | dms_db | Create this database |
| DB_USERNAME | dms_user | Create this user |
| CACHE_DRIVER | file | Upgrade to Redis for scale |
| SESSION_DRIVER | file | Upgrade to Redis for multi-server |
| QUEUE_CONNECTION | sync | Use 'database' for async jobs |

---

## 🚀 One-Command Deployment (After Initial Setup)

```bash
#!/bin/bash
# Run this from /var/www/dms

git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan cache:clear
sudo systemctl restart nginx
echo "✅ Deployment complete!"
```

---

## ✅ Health Checks After Deployment

```bash
# Check application status
php artisan --version

# Verify database
php artisan tinker
>>> DB::select('SELECT 1')
>>> exit

# Check web access
curl https://yourdomain.com/login

# Check file permissions
ls -la storage bootstrap/cache

# Monitor logs
tail -f storage/logs/laravel.log
```

---

## 📋 Pre-Deployment Reminders

- [ ] Update .env with production values
- [ ] Set APP_DEBUG=false
- [ ] Set APP_ENV=production
- [ ] Generate APP_KEY (php artisan key:generate)
- [ ] Configure database credentials
- [ ] Set up SSL certificate
- [ ] Create database and user
- [ ] Set proper file permissions
- [ ] Configure backups
- [ ] Test on staging first
- [ ] Have rollback plan ready
- [ ] Document deployment steps for team

---

## 🔐 Security Essentials

1. **Never** commit `.env` to version control
2. **Always** use HTTPS (SSL/TLS)
3. **Limit** admin access by IP if possible
4. **Backup** database before major changes
5. **Monitor** error logs regularly
6. **Update** PHP and packages monthly
7. **Use** strong database passwords
8. **Enable** firewall (UFW)
9. **Disable** SSH root login
10. **Test** disaster recovery procedures

---

## 📞 Support

For any deployment issues:
- **Developer**: Hafeez Ali
- **Phone**: +92 300 3982289
- **Email**: (Add if available)

---

**Status**: ✅ **READY FOR PRODUCTION** | **Date**: April 6, 2026
