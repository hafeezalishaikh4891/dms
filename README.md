# Document Management System (DMS)

**Created by Hafeez Ali** | **Version 1.0.0** | **Production Ready**

> "Empowering Campus Documentation Excellence"

A complete, production-ready web-based Document Management System for university campus procurement and multi-department document sharing.

---

## 📋 Table of Contents

- [About Developer](#about-developer)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [API & Routes](#api--routes)
- [Role-Based Access Control](#role-based-access-control)
- [Security](#security)
- [Troubleshooting](#troubleshooting)

## 👨‍💻 About Developer

**Hafeez Ali** is a passionate full-stack software developer dedicated to creating professional, production-grade web applications with clean code and exceptional user experiences.

### Contact Information
- **Phone**: +92 300 3982289
- **Location**: Lahore, Pakistan

### Key Expertise
- **Backend**: Laravel Framework, PHP 8.2+, MySQL Database Design
- **Frontend**: Bootstrap 5, Responsive Design, Blade Templates, JavaScript
- **Architecture**: MVC Pattern, Clean Code Principles, Design Patterns
- **Security**: Authentication, Authorization, Data Encryption, RBAC

This project represents a commitment to delivering enterprise-grade software with attention to institutional excellence and professional standards.

---

## 🎯 Features

### Core Features
- ✅ **Document Upload**: Secure upload for PDF, JPG, PNG files (max 50MB)
- ✅ **Auto Document Code Generation**: Format `{DEPT}-{YEAR}-{SEQUENCE}` (e.g., `FIN-2026-001`)
- ✅ **Document Metadata**: Code, Department, Year, Type, Description, Uploader, Date
- ✅ **Role-Based Access Control (RBAC)**: 
  - Admin: Full system access
  - Procurement: Upload, Edit, Delete
  - Finance, HR: View Only
- ✅ **Search & Filter System**: By code, department, year, document type with pagination
- ✅ **Document Preview**: In-browser PDF/image viewing
- ✅ **Download Management**: Download tracking with permissions
- ✅ **Dashboard**:
  - Total documents count
  - Documents per department
  - Recent uploads
  - User activity tracking
  - Top viewed documents
  - Document type distribution
- ✅ **Audit Logging**: Complete tracking of uploads, views, downloads, deletions
- ✅ **Admin Panel**:
  - User management with role assignment
  - Comprehensive audit logs
  - Export documents to CSV
- ✅ **Bonus Features**:
  - QR code generation for documents
  - Mobile responsive design
  - Clean, intuitive UI

## 🛠 Tech Stack

- **Backend**: Laravel 11 (latest)
- **Frontend**: Blade Template Engine with Bootstrap 5
- **Database**: MySQL 8.0+
- **Authentication**: Laravel built-in Auth
- **Authorization**: Spatie Laravel Permission package
- **File Storage**: Secure private storage (not public folder)
- **PDF/Image Viewing**: Browser-based preview

## 📦 Requirements

- PHP 8.2 or higher
- Composer
- MySQL 8.0+
- Node.js & npm (optional, for asset compilation)
- 50MB+ storage for documents

## 🚀 Installation

### Step 1: Clone Repository
```bash
cd c:\Users\hali\Desktop\DMS
# Repository files are already provided
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Generate Application Key
```bash
php artisan key:generate
```

### Step 4: Configure Environment
Edit `.env` file:
```
APP_NAME="Document Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dms_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Create Database
```bash
# Using MySQL CLI
mysql -u root -p
CREATE DATABASE dms_db;
EXIT;
```

### Step 6: Run Migrations
```bash
php artisan migrate
```

### Step 7: Seed Database
```bash
php artisan db:seed
```

### Step 8: Create Storage Link
```bash
php artisan storage:link
```

### Step 9: Start Development Server
```bash
php artisan serve
```

Server will be available at `http://localhost:8000`

## 🔧 Configuration

### Database Configuration
Located in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=dms_db
DB_USERNAME=root
DB_PASSWORD=
```

### Mail Configuration
For production, update in `.env`:
```
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
```

### File Storage
Documents are stored in `storage/app/private/documents/` for security.
Configure in `config/filesystems.php` if needed.

## 📊 Database Setup

### Migrations
Located in `database/migrations/`:
1. `2024_01_01_000001_create_users_table.php`
2. `2024_01_01_000002_create_departments_table.php`
3. `2024_01_01_000003_create_documents_table.php`
4. `2024_01_01_000004_create_audit_logs_table.php`
5. `2024_01_01_000005_create_qr_codes_table.php`
6. `2024_01_01_000006_create_permission_tables.php`

### Database Schema

#### Users Table
```
- id (Primary Key)
- name (String)
- email (String, Unique)
- password (String, Hashed)
- department_id (Foreign Key)
- is_active (Boolean, default: true)
- email_verified_at (Timestamp)
- remember_token (String)
- created_at, updated_at (Timestamps)
```

#### Departments Table
```
- id (Primary Key)
- name (String, Unique)
- code (String, Unique) - e.g., FIN, PROC, HR, ADMIN
- description (Text)
- created_at, updated_at (Timestamps)
```

#### Documents Table
```
- id (Primary Key)
- document_code (String, Unique, Indexed) - e.g., FIN-2026-001
- department_id (Foreign Key)
- year (Integer)
- document_type (String) - Invoice, Letter, Contract, etc.
- title (String)
- description (Text)
- uploaded_by (Foreign Key to Users)
- file_name (String)
- file_path (String)
- file_size (BigInteger)
- mime_type (String)
- is_visible (Boolean) - Controls access visibility
- created_at, updated_at (Timestamps)
- deleted_at (Soft Delete Timestamp)
- Indexes: department_id+year, document_type+year, created_at
```

#### Audit Logs Table
```
- id (Primary Key)
- user_id (Foreign Key)
- document_id (Foreign Key, Nullable)
- action (String) - upload, view, download, delete, update
- ip_address (IP Address)
- user_agent (Text)
- description (Text)
- created_at, updated_at (Timestamps)
- Indexes: user_id+created_at, document_id+action, action
```

#### QR Codes Table
```
- id (Primary Key)
- document_id (Foreign Key, Unique)
- qr_code_data (Text)
- qr_code_path (String)
- created_at, updated_at (Timestamps)
```

## 👥 Usage

### Default Test Users

After seeding database, use these credentials:

| Email | Password | Role | Department |
|-------|----------|------|-----------|
| admin@dms.local | password123 | Admin | Administration |
| john.procurement@dms.local | password123 | Procurement | Procurement |
| jane.procurement@dms.local | password123 | Procurement | Procurement |
| manager@finance.local | password123 | Finance | Finance |
| manager@hr.local | password123 | HR | Human Resources |

### User Workflows

#### For Procurement Department
1. Login with procurement credentials
2. Navigate to "Upload Document"
3. Select file, fill metadata, submit
4. System auto-generates document code (e.g., PROC-2026-001)
5. View, edit, or delete own documents
6. Document becomes visible to other departments

#### For Finance/HR Departments
1. Login with respective credentials
2. Navigate to Documents
3. Search by code or filter by department/year/type
4. View and download available documents
5. Cannot upload, edit, or delete

#### For Admin
1. Access admin dashboard
2. Manage users and assign roles
3. View comprehensive audit logs
4. Export all documents as CSV
5. Full system control

## 📍 Project Structure

```
DMS/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DocumentController.php
│   │   │   ├── DashboardController.php
│   │   │   └── AdminController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Document.php
│   │   ├── Department.php
│   │   ├── AuditLog.php
│   │   └── QRCode.php
│   ├── Policies/
│   │   └── DocumentPolicy.php
│   ├── Services/
│   │   ├── DocumentService.php
│   │   ├── AuditService.php
│   │   └── QRCodeService.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_departments_table.php
│   │   ├── 2024_01_01_000003_create_documents_table.php
│   │   ├── 2024_01_01_000004_create_audit_logs_table.php
│   │   ├── 2024_01_01_000005_create_qr_codes_table.php
│   │   └── 2024_01_01_000006_create_permission_tables.php
│   └── seeders/
│       ├── RolePermissionSeeder.php
│       ├── DepartmentSeeder.php
│       ├── UserSeeder.php
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── documents/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── audit-logs.blade.php
│       │   └── users/
│       │       ├── index.blade.php
│       │       └── edit.blade.php
│       ├── dashboard.blade.php
│       └── welcome.blade.php
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── documents/
├── public/
├── .env
├── .env.example
├── composer.json
└── README.md
```

## 🔐 Role-Based Access Control

### Roles & Permissions

#### Admin Role
- Full system access
- Manage users
- View all documents
- Access audit logs
- Export data

#### Procurement Role
- Upload documents
- View all documents
- Edit own documents
- Delete own documents
- Download documents

#### Finance Role
- View documents
- Download documents
- Cannot upload or delete

#### HR Role
- View documents
- Download documents
- Cannot upload or delete

### Permission Enforcement
- **Controller Level**: Using `authorize()` method in controllers
- **Policy Level**: `DocumentPolicy` class for fine-grained control
- **Middleware Level**: `AdminMiddleware` for admin-only routes
- **Blade Level**: `@can()` directives in views

## 🔒 Security

### File Upload Security
- File type validation (PDF, JPG, PNG only)
- File size limit (50MB)
- Files stored in private storage (not accessible publicly)
- Served through controller with permission checks

### Access Control
- Signed URLs or controller-based file serving
- IP address logging for all actions
- User agent logging
- Comprehensive audit trail

### IDOR Prevention
- All document access checked against user's roles/permissions
- Database queries filtered by user ID
- Authorization policies enforced

### Password Security
- Bcrypt hashing
- Minimum 8 characters required
- Password confirmation on registration

## 📝 Routes

### Public Routes
- `GET /` - Welcome page
- `GET /login` - Login form
- `POST /login` - Process login
- `GET /register` - Register form
- `POST /register` - Process registration

### Protected Routes (Authenticated)
```
GET /dashboard - User dashboard
GET /documents - Documents list (search/filter)
GET /documents/create - Upload form
POST /documents - Store upload
GET /documents/{id} - View document
GET /documents/{id}/preview - Preview document
GET /documents/{id}/download - Download document
GET /documents/{id}/edit - Edit form
PUT /documents/{id} - Update document
DELETE /documents/{id} - Delete document
```

### Admin Routes (Admin Only)
```
GET /admin - Admin dashboard
GET /admin/users - Manage users
GET /admin/users/{id}/edit - Edit user
PUT /admin/users/{id} - Update user
GET /admin/audit-logs - View audit logs
GET /admin/export-documents - Export CSV
```

## 🎨 UI/UX Features

- **Responsive Design**: Mobile-friendly Bootstrap 5 layout
- **Sidebar Navigation**: Easy access to all features
- **Search & Filter**: Fast document discovery
- **Document Code Display**: Monospace font for clarity
- **Status Badges**: Visual indicators for visibility and roles
- **Form Validation**: Client and server-side validation
- **Alert Messages**: Success/error feedback
- **Pagination**: Efficient loading of large datasets

## 🐛 Troubleshooting

### Database Connection Error
```
SOLUTION: Ensure MySQL is running and credentials in .env are correct
php artisan migrate:refresh --seed
```

### Permission Denied Error
```
SOLUTION: Set proper Windows file permissions or run:
php artisan cache:clear
php artisan config:clear
```

### File Upload Error
```
SOLUTION: Ensure storage directory is writable
php artisan storage:link
```

### 404 on Routes
```
SOLUTION: Clear route cache
php artisan route:clear
```

## 📞 Support

For issues or questions, check:
1. `.env` configuration
2. Database connection
3. File permissions on storage directory
4. Laravel logs in `storage/logs/`

## 📄 License

MIT License - 2026

---

## 👨‍💻 Developer Credits

**Created by Hafeez Ali**

### Project Details
- **Project Name**: UITU Document Management System (DMS)
- **Version**: 1.0.0
- **Status**: Production Ready
- **Last Updated**: April 2026
- **Slogan**: Empowering Campus Documentation Excellence

### Developed With
- **Language**: PHP 8.3+
- **Framework**: Laravel 11.x
- **Database**: MySQL 8.0+
- **Frontend**: Bootstrap 5.3, HTML5, CSS3
- **Security**: Laravel Security, Spatie Permission

### Code Quality Standards
- Clean, readable, and well-documented code
- follows SOLID principles and design patterns
- Professional inline comments and docblocks
- MVC architecture with service layer separation
- Comprehensive error handling and validation
- Audit logging and compliance tracking

### Contact Developer
- **Phone**: +92 300 3982289
- **Location**: Lahore, Pakistan

### View More About Developer
Visit the [About Developer](/about-developer) page within the application for detailed information about the development process and system architecture.

---

**System Ready for Production Deployment**

This DMS is fully functional and production-ready with:
- Complete error handling
- Input validation
- CSRF protection
- SQL injection prevention
- Secure file handling
- Comprehensive audit logging
- Role-based access control
- Responsive design
- Professional code organization
- Developer-grade documentation
