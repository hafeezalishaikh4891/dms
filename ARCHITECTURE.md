# DMS System Architecture

**Created by Hafeez Ali** | **Professional-Grade Document Management System**

Complete visual representation of the Document Management System architecture, data flows, and component relationships.

---

## 🏗️ High-Level System Architecture

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        USER INTERFACE (BLADE)                           │
├─────────────────────────────────────────────────────────────────────────┤
│  ┌──────────────┐  ┌──────────────┐  ┌───────────────┐  ┌────────────┐ │
│  │ Auth Views   │  │ Document     │  │ Admin Panel   │  │  Dashboard │ │
│  │              │  │ Views        │  │               │  │            │ │
│  │ login.blade  │  │ index.blade  │  │ users.blade   │  │ index.blade│ │
│  │ register...  │  │ create.blade │  │ audit-logs... │  │            │ │
│  │              │  │ show.blade   │  │ dashboard...  │  │            │ │
│  │              │  │ edit.blade   │  │               │  │            │ │
│  └──────────────┘  └──────────────┘  └───────────────┘  └────────────┘ │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │ HTTP Requests
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                      ROUTING LAYER (routes/web.php)                     │
├─────────────────────────────────────────────────────────────────────────┤
│  Public Routes: /, /login, /register                                    │
│  Protected Routes: /dashboard, /documents/*,  /documents/{id}/*         │
│  Admin Routes: /admin/*, /admin/users/*, /admin/audit-logs             │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                    MIDDLEWARE LAYER                                      │
├─────────────────────────────────────────────────────────────────────────┤
│  ┌─────────────────────────────────────────────────────────┐           │
│  │ Authentication Middleware                               │           │
│  │ - Checks if user is logged in                          │           │
│  │ - Redirects to /login if not authenticated             │           │
│  └─────────────────────────────────────────────────────────┘           │
│                          ▼                                              │
│  ┌─────────────────────────────────────────────────────────┐           │
│  │ AdminMiddleware                                         │           │
│  │ - Checks if user has Admin role                        │           │
│  │ - Aborts with 403 if not authorized                    │           │
│  └─────────────────────────────────────────────────────────┘           │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                    CONTROLLER LAYER                                      │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│ ┌──────────────────────┐  ┌─────────────────────────┐                 │
│ │ AuthController       │  │ DocumentController      │                 │
│ │                      │  │                         │                 │
│ │ showLoginForm()      │  │ index()                 │                 │
│ │ login()              │  │ create()                │                 │
│ │ showRegisterForm()   │  │ store()                 │                 │
│ │ register()           │  │ show()                  │                 │
│ │ logout()             │  │ preview()               │                 │
│ └──────────────────────┘  │ download()              │                 │
│                            │ edit()                  │                 │
│ ┌──────────────────────┐  │ update()                │                 │
│ │ DashboardController  │  │ destroy()               │                 │
│ │                      │  └─────────────────────────┘                 │
│ │ index()              │                                              │
│ └──────────────────────┘  ┌─────────────────────────┐                │
│                           │ AdminController         │                │
│                           │                         │                │
│                           │ index()                 │                │
│                           │ manageUsers()           │                │
│                           │ editUser()              │                │
│                           │ updateUser()            │                │
│                           │ auditLogs()             │                │
│                           │ exportDocuments()       │                │
│                           └─────────────────────────┘                │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │ Calls
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                  POLICY & AUTHORIZATION LAYER                            │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌─────────────────────────────────────────────────────┐               │
│  │ DocumentPolicy                                      │               │
│  │                                                     │               │
│  │ upload(User $user)                                 │               │
│  │   → Check if user->hasRole(['Procurement', 'Admin'])│              │
│  │                                                     │               │
│  │ view(User $user, Document $doc)                    │               │
│  │   → Admin,Procurement can view all                 │              │
│  │   → Others only if doc->is_visible                 │              │
│  │                                                     │               │
│  │ update(User $user, Document $doc)                  │               │
│  │   → Admin can update all                           │               │
│  │   → Procurement can update own                      │               │
│  │                                                     │               │
│  │ delete(User $user, Document $doc)                  │               │
│  │   → Admin can delete all                           │               │
│  │   → Procurement can delete own                      │               │
│  │                                                     │               │
│  └─────────────────────────────────────────────────────┘               │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │ Calls (if auth passes)
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                    SERVICE LAYER (BUSINESS LOGIC)                        │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌──────────────────────┐  ┌──────────────────┐  ┌────────────────┐  │
│  │ DocumentService      │  │ AuditService     │  │ QRCodeService  │  │
│  │                      │  │                  │  │                │  │
│  │ generateDocCode()    │  │ log()            │  │ generateQR()   │  │
│  │ validateUpload()     │  │ getDocLogs()     │  │ getOrCreate()  │  │
│  │ storeFile()          │  │ getUserLogs()    │  │                │  │
│  │ getDocByCode()       │  │ getSummary()     │  │                │  │
│  │ canViewDocument()    │  │                  │  │                │  │
│  │ canUploadDocument()  │  │                  │  │                │  │
│  │ canDeleteDocument()  │  │                  │  │                │  │
│  │                      │  │                  │  │                │  │
│  └──────────────────────┘  └──────────────────┘  └────────────────┘  │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │ Interacts with
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                    MODEL LAYER (ORM - Eloquent)                          │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌──────────────┐  ┌────────────────┐  ┌─────────────┐               │
│  │ User         │  │ Document       │  │ Department  │               │
│  │              │  │                │  │             │               │
│  │ id (PK)      │  │ id (PK)        │  │ id (PK)     │               │
│  │ name         │  │ document_code  │  │ name        │               │
│  │ email (UK)   │  │ department_id  │<<├─ code (UK)  │               │
│  │ password     │  │ year           │  │ description │               │
│  │ dept_id  (FK)│<<├─ document_type │  └─────────────┘               │
│  │ is_active    │  │ title          │                                │
│  │ roles (M2M)  │  │ description    │               ┌────────────┐   │
│  │ auditLogs    │  │ uploaded_by(FK)│──────────────▶│ AuditLog   │   │
│  │ documents    │  │ file_name      │               │            │   │
│  │              │  │ file_path      │               │ id (PK)    │   │
│  │              │  │ file_size      │               │ user_id(FK)│   │
│  │              │  │ mime_type      │               │ doc_id(FK) │   │
│  │              │  │ is_visible     │               │ action     │   │
│  │              │  │ created_at     │               │ ip_address │   │
│  │              │  │ updated_at     │               │ user_agent │   │
│  │              │  │ deleted_at(SD) │               │ description│   │
│  │              │  │ qrCode (1:1)   │──────┐       │            │   │
│  │              │  │                │      │       └────────────┘   │
│  │              │  └────────────────┘      │                        │
│  │              │                          │       ┌────────────┐   │
│  │              │                          └──────▶│ QRCode     │   │
│  │              │                                  │            │   │
│  └──────────────┘                                  │ id (PK)    │   │
│        │                                           │ doc_id(FK) │   │
│        │                                           │ qr_data    │   │
│        └──────────────────────────────────────────▶│ qr_path    │   │
│             (many users have roles)                │            │   │
│                                                    └────────────┘   │
│  ┌──────────────┐  ┌────────────────┐                              │
│  │ Role         │  │ Permission     │                              │
│  │              │  │                │                              │
│  │ id (PK)      │  │ id (PK)        │                              │
│  │ name         │  │ name           │                              │
│  │ permissions  │<<├─ guard_name    │                              │
│  │              │  │                │                              │
│  └──────────────┘  └────────────────┘                              │
│        │                                                            │
│        └──────────────────────────────────────────────────────────│
│             (via role_has_permissions junction)                   │
│                                                                     │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │ Persists to
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                    DATABASE LAYER (MySQL 8.0+)                           │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  users    ◄──FK──► departments                                          │
│    ◄─┬────────────┴──────────────────┬───────────────┬────────────────│
│      │                               │               │                 │
│      └──FK──► documents ────FK──► audit_logs    qr_codes             │
│                      │                                                  │
│                      ├─ Indexes: document_code, department_id,year    │
│                      ├─ Composite: (department_id,year),             │
│                      │             (document_type,year)              │
│                      └─ Soft delete: deleted_at timestamp            │
│                                                                          │
│  roles  ◄─M2M─► permissions                                            │
│    │                                                                     │
│    └──►┌──────────────────────────────────────────────────┐           │
│       │ RBAC Junction Tables:                             │           │
│       │ - role_has_permissions (role_id, permission_id)  │           │
│       │ - model_has_roles (role_id, model_id, model_type)│           │
│       │ - model_has_permissions (same structure)         │           │
│       └──────────────────────────────────────────────────┘           │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
                                 │
                                 │ File Storage
                                 ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                    FILE STORAGE (PRIVATE)                                │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  storage/app/private/documents/                                         │
│   ├─ TIMESTAMP_filename.pdf                                            │
│   ├─ TIMESTAMP_filename.jpg                                            │
│   ├─ TIMESTAMP_filename.png                                            │
│   └─ ... (encrypted file paths, not web accessible)                   │
│                                                                          │
│  Note: Files served through DocumentController@download()              │
│        with permission checks                                          │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## 🔄 User Authentication Flow

```
┌─────────────────────────────────────────────────────────┐
│                    USER VISIT                           │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  GET /dashboard                                         │
│        ▼                                                 │
│  ┌──────────────────────────────────┐                  │
│  │ Auth Middleware Check            │                  │
│  └────┬─────────────────────────────┘                  │
│       │                                                  │
│  ┌────┴─────────────┬─────────────────┐               │
│  │ Authenticated?   │                 │               │
│  └────┬─────────────┘                 │               │
│       │                                │               │
│   YES │                                │ NO            │
│       ▼                                ▼               │
│  Proceed to    ◄────────────────  Redirect to          │
│  DashboardController                  /login           │
│       │                                                 │
│       │                                                 │
│       ▼                                                 │
│  Load statistics                                       │
│  Load related data                                     │
│  Render dashboard.blade.php                            │
│       │                                                 │
│       ▼                                                 │
│  Return HTML response to browser                       │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## 📤 Document Upload Flow

```
┌─────────────────────────────────────────────────────────────────┐
│                    USER UPLOADS DOCUMENT                        │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  Form Submission: POST /documents                               │
│        │                                                         │
│        ├─ file: PDF/JPG/PNG (< 50MB)                            │
│        ├─ department_id: Foreign ID                             │
│        ├─ year: 2026                                            │
│        ├─ document_type: "Invoice"                              │
│        ├─ title: "Procurement Invoice Q1"                       │
│        └─ description: "Q1 procurement invoice"                 │
│                                                                   │
│        ▼                                                         │
│  ┌─────────────────────────────────┐                           │
│  │ Request Validation              │                           │
│  │ - File type check               │                           │
│  │ - File size check (≤50MB)       │                           │
│  │ - Required fields               │                           │
│  │ - Department exists             │                           │
│  └────┬────────────────────────────┘                           │
│       │                                                          │
│   ┌───┴─────────────────┬──────────────‐──┐                  │
│   │                     │                  │                  │
│   │ INVALID            │ VALID            │                  │
│   ▼                     ▼                  │                  │
│ Validation           ┌─────────────────────┘                 │
│ Error Page     │ DocumentController@store()                │
│                │                                            │
│                ├─ Authorize('upload', Document::class)    │
│                │  → DocumentPolicy@upload()                │
│                │  → Check hasRole(['Procurement','Admin'])│
│                │                                            │
│                │  ┌──────┬──────┐                         │
│                │  │      │      │                         │
│                │ NOT   YES     │                         │
│                │  │      │      │                         │
│                │  │      ├─────────────────┐             │
│                │  │      │ generateDocCode │             │
│                │  │      └────┬────────────┘             │
│                │  │           │                          │
│                │  │   Returns: FIN-2026-001              │
│                │  │           FIN-2026-002              │
│                │  │           etc.                       │
│                │  │           │                          │
│                │  │           ├─────────────────┐        │
│                │  │           │ storeFile()     │        │
│                │  │           └────┬────────────┘        │
│                │  │                │                     │
│                │  │  Returns path:                        │
│                │  │  timestmp_filename.pdf               │
│                │  │           │                          │
│                │  │           ├─ Document::create()       │
│                │  │           │  INSERT into documents    │
│                │  │           │  (document_code, dept_id, │
│                │  │           │   year, type, title,      │
│                │  │           │   description, uploaded_by,│
│                │  │           │   file_name, file_path,   │
│                │  │           │   file_size, mime_type)   │
│                │  │           │                          │
│                │  │           ├─ QRCodeService::generateQR()
│                │  │           │  Generate QR data        │
│                │  │           │  Store in qr_codes table │
│                │  │           │                          │
│                │  │           ├─ AuditService::log()     │
│                │  │           │  INSERT into audit_logs  │
│                │  │           │  (user_id, document_id,  │
│                │  │           │   action='upload',       │
│                │  │           │   ip_address,            │
│                │  │           │   user_agent,            │
│                │  │           │   description)           │
│                │  │           │                          │
│                │  │           ▼                          │
│                │  │    Redirect to:                       │
│                │  │    /documents/$document->id           │
│                │  │    with success message               │
│                │  │                                       │
│                │  ▼                                       │
│    Abort 403                       ▼                       │
│    "Unauthorized"          Display document Detail        │
│                                                             │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔍 Document Search & Filter Flow

```
┌──────────────────────────────────────────────────────────┐
│         USER SEARCHES & FILTERS DOCUMENTS               │
├──────────────────────────────────────────────────────────┤
│                                                           │
│  GET /documents                                          │
│     ?search=FIN-2026-001                                 │
│     &department=2                                        │
│     &year=2026                                           │
│     &document_type=Invoice                               │
│                                                           │
│        ▼                                                  │
│  ┌─────────────────────────────────┐                    │
│  │ DocumentController@index()       │                    │
│  └────┬────────────────────────────┘                    │
│       │                                                   │
│       ├─ $query = Document::with('department',          │
│       │                          'uploadedBy')          │
│       │                                                   │
│       ├─ if search='FIN-2026-001'                        │
│       │    $query->where('document_code',               │
│       │                  'like',                        │
│       │                  '%FIN-2026-001%')              │
│       │                 (Fast lookup via INDEX)         │
│       │                                                   │
│       ├─ if department=2                                 │
│       │    $query->where('department_id', 2)            │
│       │                                                   │
│       ├─ if year=2026                                    │
│       │    $query->where('year', 2026)                  │
│       │                                                   │
│       ├─ if document_type='Invoice'                      │
│       │    $query->where('document_type', 'Invoice')    │
│       │                                                   │
│       ├─ Check Role-Based Visibility:                   │
│       │    if NOT hasRole(['Admin','Procurement'])      │
│       │        $query->where('is_visible', true)        │
│       │                                                   │
│       ├─ Sort & Paginate:                               │
│       │    ->latest()->paginate(15)                     │
│       │                                                   │
│       ▼                                                   │
│  Load results from database (via indexes for speed)    │
│        │                                                  │
│        ▼                                                  │
│  Return view('documents.index', [                       │
│      'documents' => $documents,  // Paginated          │
│      'departments' => $depts,                           │
│      'years' => $years,                                 │
│      'documentTypes' => $types                          │
│  ])                                                     │
│        │                                                  │
│        ▼                                                  │
│  Render table with:                                     │
│  ├─ Document Code (code field)                         │
│  ├─ Title (title field)                                │
│  ├─ Department (relationship)                          │
│  ├─ Type (document_type)                               │
│  ├─ Year (year field)                                  │
│  ├─ Uploaded By (relationship)                         │
│  ├─ Date (created_at)                                  │
│  └─ Actions (View, Download, Edit, Delete)            │
│                                                           │
│  Pagination Links:                                      │
│  | 1 | 2 | 3 | ... | Next                              │
│                                                           │
└──────────────────────────────────────────────────────────┘
```

---

## 📋 Admin Audit Log Flow

```
┌──────────────────────────────────────────────────────────┐
│          ADMIN VIEWS AUDIT LOGS                          │
├──────────────────────────────────────────────────────────┤
│                                                           │
│  GET /admin/audit-logs                                   │
│     ?action=upload                                       │
│     &user_id=5                                           │
│                                                           │
│        ▼                                                  │
│  ┌─────────────────────────────────┐                    │
│  │ AdminController@auditLogs()     │                    │
│  └────┬────────────────────────────┘                    │
│       │                                                   │
│       ├─ $query = AuditLog::with('user','document')    │
│       │                                                   │
│       ├─ if action='upload'                              │
│       │    $query->where('action', 'upload')            │
│       │      (Fast lookup via INDEX on action)          │
│       │                                                   │
│       ├─ if user_id=5                                    │
│       │    $query->where('user_id', 5)                  │
│       │      (Fast lookup via INDEX on user_id)         │
│       │                                                   │
│       ├─ Paginate: $query->latest()->paginate(50)       │
│       │                                                   │
│       ▼                                                   │
│  Returns audit log entries:                             │
│  ┌─────────────────────────────────────────┐           │
│  │ User: John Procurement                  │           │
│  │ Action: UPLOAD (badge)                  │           │
│  │ Document: FIN-2026-001                  │           │
│  │ IP: 192.168.1.100                       │           │
│  │ Description: Uploaded document: FIN-... │           │
│  │ Date: 2026-03-20 14:32:15               │           │
│  │                                         │           │
│  │ ---                                     │           │
│  │ User: Finance Manager                   │           │
│  │ Action: VIEW (badge)                    │           │
│  │ Document: FIN-2026-001                  │           │
│  │ IP: 192.168.1.105                       │           │
│  │ Description:                            │           │
│  │ Date: 2026-03-20 15:10:22               │           │
│  └─────────────────────────────────────────┘           │
│                                                           │
│  Each action is tracked:                                │
│  ├─ upload    - Document uploaded                       │
│  ├─ view      - Document viewed                         │
│  ├─ download  - Document downloaded                     │
│  ├─ delete    - Document deleted                        │
│  └─ update    - Document updated                        │
│                                                           │
│  Filters available:                                     │
│  ├─ By action type (dropdown)                           │
│  ├─ By user (multi-select)                              │
│  └─ By date range (optional)                            │
│                                                           │
└──────────────────────────────────────────────────────────┘
```

---

## 🔐 Authorization Decision Tree

```
┌─────────────────────────────────────────────────────────┐
│              USER REQUESTS ACTION                       │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  REQUEST: Can User Upload Document?                     │
│                                                          │
│        ▼                                                 │
│  ┌────────────────────┐                                │
│  │ Authentication Check│                               │
│  └────┬───────────────┘                               │
│       │                                                 │
│  ┌────┴──────────┬────────────────┐                   │
│  │               │                │                   │
│  │ YES          │ NO              │                   │
│  ▼              ▼                 │                   │
│ Proceed    Redirect to       │                         │
│            /login            │                         │
│  │              │                │                   │
│  └──────┬───────┘                │                   │
│         │                        │                   │
│         ▼                        │                   │
│  ┌──────────────────┐           │                   │
│  │ Authorization    │           │                   │
│  │ Check (Gate)     │           │                   │
│  │                  │           │                   │
│  │ authorize(       │           │                   │
│  │   'upload',      │           │                   │
│  │   Document::class│           │                   │
│  │ )                │           │                   │
│  └────┬──────────────┘           │                   │
│       │                          │                   │
│       ├─▶ DocumentPolicy:        │                   │
│       │   @upload()              │                   │
│       │                          │                   │
│       │   Check:                 │                   │
│       │   $user->hasRole(        │                   │
│       │     ['Procurement',      │                   │
│       │      'Admin']            │                   │
│       │   )                      │                   │
│       │                          │                   │
│  ┌────┴──────────────────┬───────┼────────────┐    │
│  │                       │       │            │     │
│  │ IS ADMIN/PROC?        │       │ IS OTHER? │     │
│  │                       │       │            │     │
│  │ YES                  │ NO    │ YES         │    │
│  ▼                      ▼       ▼             │     │
│ Allow            Abort 403   Allow           │    │
│ document/create  Forbidden   hidden fields   │    │
│                                              │    │
│  ├─ Show form          ├─ Show error        ├─▶ Forbidden  │
│  ├─ User can fill      ├─ Message: "You    │    (403)    │
│  ├─ User can submit    │  don't have        │              │
│  └─ File processed     │  permission to     │              │
│                        │  upload"           │              │
│                        └─ Redirect home    │              │
│                                             │              │
└─────────────────────────────────────────────┴──────────────┘

Similar decision trees for:
├─ Can User View Document?
│  ├─ Check: is_visible OR hasRole(['Admin','Proc'])
│  └─ Return document or 403
│
├─ Can User Edit Document?
│  ├─ Check: Admin OR (Proc AND uploaded_by == user_id)
│  └─ Return form or 403
│
└─ Can User Delete Document?
   ├─ Check: Admin OR (Proc AND uploaded_by == user_id)
   └─ Execute delete or 403
```

---

## 📊 Database Relationship Diagram

```
                ┌─────────────────────────┐
                │       DEPARTMENTS       │
                │                         │
                │ PK: id                  │
                │ name (UK)               │
                │ code (UK) {FIN,PROC..}  │
                │ description             │
                │ timestamps              │
                └────────┬────────────────┘
                         │ 1:N
                         │
        ┌────────────────┼─────────────────┐
        │                │                 │
        │ 1:N            │ 1:N              │ 1:N
        ▼                ▼                  ▼
      ┌──────────────┐ ┌──════════────┐ ┌──────────┐
      │   USERS      │ │  DOCUMENTS   │ │ AU...LOG │
      │              │ │              │ │          │
      │ PK: id       │ │ PK: id       │ │ PK: id   │
      │ name         │ │ document_code│ │ user_id  │
      │ email (UK)   │ │(UK) {IDX}    │ │  {FK,IDX}│
      │ password     │ │ dept_id {FK} │ │ doc_id   │
      │ dept_id {FK} │ │   {IDX}      │ │  {FK}    │
      │ is_active    │ │ year {IDX}   │ │ action   │
      │ timestamps   │ │ document_type│ │  {IDX}   │
      │              │ │ title        │ │ ip_...   │
      │ RELATIONS:   │ │ description  │ │ user...  │
      │ -department  │ │ uploaded_by  │ │ desc...  │
      │  (belongs)   │ │   {FK,IDX}   │ │ timestamps │
      │ -documents   │ │ file_name    │ │          │
      │ -auditLogs   │ │ file_path    │ │ RELATIONS│
      │ -roles(M2M)  │ │ file_size    │ │ -user    │
      │              │ │ mime_type    │ │ -document│
      └──────────────┘ │ is_visible   │ └──────────┘
                       │ timestamps   │
                       │ deleted_at   │
                       │  (SoftDel)   │
                       │              │
                       │ RELATIONS:   │
                       │ -department  │
                       │ -uploadedBy  │
                       │ -auditLogs   │
                       │ -qrCode      │
                       │              │
                       └──────┬───────┘
                              │ 1:1
                              │
                       ┌──────▼───────┐
                       │   QR_CODES   │
                       │              │
                       │ PK: id       │
                       │ doc_id {FK}  │
                       │ qr_data      │
                       │ qr_path      │
                       │ timestamps   │
                       └──────────────┘


RBAC Relations (Spatie):
┌──────────┐         ┌─────────────────┐        ┌────────────┐
│  ROLES   │◄────────│ role_has_perm   │───────▶│PERMISSIONS│
│          │         │                 │         │            │
│ id (PK)  │ N:N     │ role_id {FK}    │        │ id (PK)    │
│ name     │         │ perm_id {FK}    │        │ name       │
│ guard    │         │                 │        │ guard      │
└────┬─────┘         └─────────────────┘        └────────────┘
     │ M:N
     │
     └───────────────────────────────────────────────┐
                                                     │
                      ┌──────────────────────────────┘
                      │
                      ▼
          ┌─────────────────────┐
          │  model_has_roles    │
          │                     │
          │ model_id {FK->id}   │
          │ model_type {string} │
          │ role_id {FK}        │
          │                     │
          │ Returns: Users ◄────┘
          │ with their roles
          └─────────────────────┘
```

---

## 🚀 Deployment Architecture

```
┌─────────────────────────────────────────────────────────┐
│                   INTERNET                              │
│                (Users & Clients)                        │
└────────────────────┬────────────────────────────────────┘
                     │
                     │ HTTP/HTTPS
                     ▼
        ┌────────────────────────────┐
        │   WEB SERVER (Nginx/Apache)│
        │   ├─ Reverse Proxy         │
        │   ├─ Load Balancer (opt)   │
        │   └─ Static Assets         │
        └────────────┬───────────────┘
                     │
                     │ PHP-FPM
                     ▼
        ┌────────────────────────────┐
        │   LARAVEL APPLICATION      │
        │   ├─ Routes                │
        │   ├─ Controllers           │
        │   ├─ Models               │
        │   ├─ Services             │
        │   ├─ Policies             │
        │   └─ Middleware           │
        └────────────┬───────────────┘
                     │
        ┌────────────┴─────────────────┐
        │                              │
        ▼                              ▼
    ┌─────────────┐            ┌──────────────┐
    │   MYSQL     │            │   FILE       │
    │  DATABASE   │            │  STORAGE     │
    │             │            │              │
    │ - Users     │            │ storage/app/ │
    │ - Docs      │            │   documents/ │
    │ - Logs      │            │              │
    │ - Permissions│            │ (Private)    │
    │             │            │              │
    │ Backups     │            │ Permissions  │
    │ Replication │            │ Encrypted    │
    └─────────────┘            └──────────────┘


Session & Cache:
├─ Session Store: File (development) / Redis (production)
├─ Cache: File (dev) / Redis/Memcached (prod)
└─ Queue: Sync (dev) / Redis/Database (prod)

Security:
├─ HTTPS/SSL Certificate
├─ Firewall Rules
├─ Rate Limiting
├─ CSRF Protection
├─ SQL Injection Prevention
└─ File Upload Validation

Monitoring:
├─ Application Logs
├─ Error Tracking
├─ Performance Monitoring
├─ Backup Schedule
└─ Log Rotation
```

---

## 📈 Request Lifecycle

```
1. USER REQUEST
   └─ GET /documents?search=FIN-2026-001&department=2

2. WEB SERVER (Nginx/Apache)
   └─ Routes to public/index.php

3. LARAVEL BOOTSTRAP
   ├─ Load .env configuration
   ├─ Bootstrap application
   └─ Register service providers

4. HTTP KERNEL
   ├─ Apply global middleware
   │  ├─ TrustProxies
   │  ├─ HandleCors
   │  └─ PreventRequestsDuringMaintenance
   └─ Apply route middleware

5. ROUTING
   ├─ Match route pattern
   │  └─ Route::get('documents', 'DocumentController@index')
   └─ Load route-specific middleware
      └─ auth (check authentication)

6. MIDDLEWARE PIPELINE
   ├─ Authentication Middleware
   │  ├─ Check session
   │  ├─ Load user from database
   │  └─ Verify is_active = true
   └─ Continue to controller

7. CONTROLLER EXECUTION
   ├─ DocumentController@index()
   ├─ Build query with filters
   ├─ Execute database query
   └─ Load related data (pivot tables)

8. VIEW RENDERING
   ├─ Load Blade template
   ├─ Pass data to view
   │  ├─ $documents (paginated)
   │  ├─ $departments (dropdown)
   │  └─ $filters (current values)
   └─ Render HTML

9. HTTP RESPONSE
   ├─ Add response headers
   │  ├─ Content-Type: text/html
   │  ├─ Cache-Control headers
   │  └─ CSRF token in cookies
   └─ Send HTML to browser

10. BROWSER RENDERING
    ├─ Parse HTML
    ├─ Load CSS (Bootstrap)
    ├─ Load JavaScript
    └─ Display to user
```

---

**System Architecture Complete**
*Document Management System (DMS) v1.0 - March 2026*
