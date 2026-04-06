# Document Management System (DMS) - Project Setup Guide

This is a complete, production-ready Document Management System built with Laravel 11 for university campus document management.

## Project Overview

- **Type**: Laravel Web Application
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0+
- **Frontend**: Blade Templates + Bootstrap 5
- **Authentication**: Laravel built-in Auth
- **Authorization**: Spatie Laravel Permission

## Quick Start

### 1. Install Dependencies
```bash
composer install
```

### 2. Configure Environment
- Copy `.env.example` to `.env` 
- Update database credentials in `.env`
- Generate application key: `php artisan key:generate`

### 3. Setup Database
```bash
php artisan migrate
php artisan db:seed
```

### 4. Create Storage Link
```bash
php artisan storage:link
```

### 5. Start Development Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## Test Credentials

After seeding, use these accounts:

| Email | Password | Role |
|-------|----------|------|
| admin@dms.local | password123 | Admin |
| john.procurement@dms.local | password123 | Procurement |
| manager@finance.local | password123 | Finance |
| manager@hr.local | password123 | HR |

## Key Features

✅ Document upload with auto code generation (FIN-2026-001)
✅ Role-based access control (Admin, Procurement, Finance, HR)
✅ Search & filter documents by code, department, year, type
✅ Secure private file storage
✅ Document preview (PDF/images)
✅ Comprehensive audit logging
✅ Admin dashboard & user management
✅ Export to CSV
✅ QR code generation for documents
✅ Mobile responsive UI

## Project Structure

```
app/
  ├── Http/Controllers/     - Application controllers
  ├── Models/               - Database models
  ├── Policies/             - Authorization policies
  ├── Services/             - Business logic services
  └── Providers/            - Service providers

database/
  ├── migrations/           - Database schema
  └── seeders/              - Database seed data

resources/
  └── views/                - Blade templates

routes/
  └── web.php               - Web routes

storage/app/documents/      - Secure document storage
```

## Database Tables

- **users** - System users with roles and departments
- **departments** - PROC, FIN, HR, ADMIN
- **documents** - Document records with metadata
- **audit_logs** - Complete action tracking
- **qr_codes** - QR codes for documents
- **roles**, **permissions** - Spatie permission tables

## Important Files

- `.env` - Environment configuration
- `app/Http/Controllers/DocumentController.php` - Main document controller
- `app/Services/DocumentService.php` - Business logic service
- `database/seeders/DatabaseSeeder.php` - Initial data setup
- `resources/views/documents/` - Document views
- `routes/web.php` - Application routes

## Common Commands

```bash
# Create migration
php artisan make:migration create_table_name

# Create model
php artisan make:model ModelName

# Create controller
php artisan make:controller ControllerName

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Optimize for production
php artisan optimize
```

## API Endpoints

### Public
- `GET /` - Welcome page
- `POST /login` - User login
- `POST /register` - User registration

### Authenticated
- `GET /dashboard` - Main dashboard
- `GET /documents` - List documents
- `POST /documents` - Upload document
- `GET /documents/{id}` - View document
- `GET /documents/{id}/download` - Download
- `PUT /documents/{id}` - Update document
- `DELETE /documents/{id}` - Delete document

### Admin Only
- `GET /admin` - Admin dashboard
- `GET /admin/users` - Manage users
- `PUT /admin/users/{id}` - Update user
- `GET /admin/audit-logs` - View audit logs

## For Development

### Running Tests
```bash
php artisan test
```

### Checking Code Style
```bash
php artisan pint
```

### Debugging
- Check logs: `storage/logs/laravel.log`
- Use Laravel Debugbar (optional)
- Enable `APP_DEBUG=true` in .env

## Production Deployment

Before deploying:
1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Run `php artisan optimize`
3. Set proper file permissions
4. Configure database backups
5. Set up HTTPS
6. Configure mail service
7. Set up log rotation

## Troubleshooting

### Database Error
```bash
php artisan migrate:refresh --seed
```

### Permission Denied
```bash
php artisan storage:link
php artisan cache:clear
```

### Routing Issues
```bash
php artisan route:clear
php artisan route:cache
```

## Security Highlights

- CSRF protection on all forms
- SQL injection prevention via ORM
- Password hashing with Bcrypt
- Role-based access control
- Input validation on all requests
- Secure file upload handling
- IP address & user agent logging
- Comprehensive audit trail

## Support & Documentation

- Main README: `README.md`
- Laravel Documentation: https://laravel.com/docs
- Spatie Permission: https://spatie.be/docs/laravel-permission

---

**Project Status**: ✅ Production Ready
**Last Updated**: March 2026
