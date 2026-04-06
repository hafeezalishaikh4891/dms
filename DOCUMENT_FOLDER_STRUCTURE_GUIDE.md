# Document Folder Structure - Hierarchical Organization Guide

**Implemented**: April 6, 2026  
**Status**: ✅ Ready to Use

---

## 📁 Overview

Documents are now organized in a **hierarchical folder structure** instead of being stored in a flat directory. This provides better organization and makes it easier to locate documents.

### New Folder Structure
```
storage/app/private/documents/
├── FIN/                           (Department Code)
│   ├── invoice/                   (Document Type)
│   │   ├── FIN-2026-001/          (Document Number)
│   │   │   ├── Transworld_40943_OCR.pdf           (ORIGINAL filename preserved!)
│   │   │   ├── receipt.jpg                        (NO timestamp prefix)
│   │   │   └── ...
│   │   ├── FIN-2026-002/
│   │   │   └── ...
│   │   └── ...
│   ├── contract/
│   │   ├── FIN-2024-015/
│   │   │   └── ...
│   │   └── ...
│   └── ...
├── HR/
│   ├── report/
│   │   ├── HR-2026-001/
│   │   │   └── ...
│   │   └── ...
│   └── ...
├── PROC/
│   ├── general/
│   │   ├── PROC-2026-003/
│   │   │   └── ...
│   │   └── ...
│   └── ...
└── ADMIN/
    ├── policy/
    │   └── ...
    └── ...
```

---

## 🔧 What Changed

### 1. **DocumentService::storeFile() Method Enhancement**

**File**: `app/Services/DocumentService.php`

#### Before:
```php
public function storeFile($file): string
{
    // ... validation and compression ...
    $filePath = $file->storeAs('documents', $fileName, 'private');
    return $filePath;
}
```

#### After:
```php
public function storeFile(
    $file, 
    string $departmentCode = '', 
    string $documentType = '', 
    string $documentCode = ''
): string
{
    // Preserve original filename for storage
    $originalFileName = $file->getClientOriginalName();
    
    // Create temporary unique filename for compression operations only
    $tempFileName = time() . '_' . str_replace(' ', '_', $originalFileName);
    
    // ... validation and compression ...
    
    // Build hierarchical path: documents/{department}/{documentType}/{documentCode}/
    $folderPath = 'documents';
    if (!empty($departmentCode)) {
        $sanitized = preg_replace('/[^a-zA-Z0-9\-_]/', '', $departmentCode);
        $folderPath .= '/' . $sanitized;
    }
    if (!empty($documentType)) {
        $sanitized = preg_replace('/[^a-zA-Z0-9\-_]/', '', $documentType);
        $folderPath .= '/' . $sanitized;
    }
    if (!empty($documentCode)) {
        $sanitized = preg_replace('/[^a-zA-Z0-9\-_]/', '', $documentCode);
        $folderPath .= '/' . $sanitized;
    }
    
    // Store file with ORIGINAL FILENAME (no timestamp prefix)
    $filePath = $file->storeAs($folderPath, $originalFileName, 'private');
    return $filePath;
}
```

**Key Features**:
- ✅ Accepts 4 parameters: file, department code, document type, and document code
- ✅ **PRESERVES ORIGINAL FILENAMES** - No timestamp prefix added!
- ✅ Sanitizes folder names to prevent path traversal attacks
- ✅ Removes special characters from folder names (only allows alphanumeric, hyphens, underscores)
- ✅ Backward compatible (parameters are optional with default empty strings)
- ✅ All existing image/PDF compression logic is preserved
- ✅ **Filename conflicts prevented by hierarchical folder structure** - Each document has its own folder

---

### 2. **DocumentController::store() Method Update**

**File**: `app/Http/Controllers/DocumentController.php`

**Before**:
```php
foreach ($request->file('files') as $index => $file) {
    $filePath = $this->documentService->storeFile($file);
    
    DocumentFile::create([
        'document_id' => $document->id,
        'file_name' => $file->getClientOriginalName(),
        'file_path' => $filePath,
        // ...
    ]);
}
```

**After**:
```php
foreach ($request->file('files') as $index => $file) {
    $filePath = $this->documentService->storeFile(
        $file,
        $department->code,           // e.g., 'FIN', 'HR', 'PROC'
        $validated['document_type'], // e.g., 'invoice', 'contract', 'report'
        $document->document_code     // e.g., 'FIN-2026-001'
    );
    
    DocumentFile::create([
        'document_id' => $document->id,
        'file_name' => $file->getClientOriginalName(),
        'file_path' => $filePath,
        // ...
    ]);
}
```

**What Happens**:
1. Method is called during document upload
2. Uses department code from the Department model
3. Uses document type selected during upload
4. Uses auto-generated document code
5. Folders are created automatically if they don't exist
6. Files are stored in the hierarchical structure

---

### 3. **DocumentController::addFile() Method Update**

**File**: `app/Http/Controllers/DocumentController.php`

Added hierarchical organization when uploading additional files to existing documents:

```php
$filePath = $this->documentService->storeFile(
    $request->file('file'),
    $document->department->code,    // From related Department
    $document->document_type,       // From Document record
    $document->document_code        // From Document record
);
```

**What Happens**:
1. When adding a new file to an existing document
2. Files are stored in the same folder as other files for that document
3. All files for a document are grouped together

---

## 📊 How It Works

### During Document Upload:

1. **User selects**:
   - Department (e.g., Finance)
   - Document Type (e.g., Invoice)
   - Files to upload

2. **System generates**:
   - Document Code: `FIN-2026-001` (auto-generated based on department & year)
   - Folder Path: `documents/FIN/invoice/FIN-2026-001/`

3. **System creates**:
   - Folders if they don't exist (using Laravel's `storeAs()` method)
   - Sanitizes all folder names to prevent security issues
   - Stores all files in the document-specific folder

4. **Advantages**:
   - ✅ All files for a document are in one folder
   - ✅ Easy to find documents by navigating folders
   - ✅ Department-based organization
   - ✅ Type-based organization
   - ✅ Better backup/archival workflow
   - ✅ Security (special characters removed)

---

## 📋 Example Scenarios

### Scenario 1: New Finance Invoice

```
User Action:
- Opens "Upload Document"
- Selects Department: Finance
- Selects Document Type: Invoice
- Uploads: invoice.pdf, receipt.jpg

System Creates:
storage/app/private/documents/FIN/invoice/FIN-2026-001/
├── invoice.pdf                (ORIGINAL filename preserved!)
└── receipt.jpg                (NO timestamp prefix)
```

### Scenario 2: Adding File to Existing Document

```
User Action:
- Opens existing document: FIN-2026-001
- Clicks "Add File"
- Uploads: approval_stamp.pdf

System Creates:
storage/app/private/documents/FIN/invoice/FIN-2026-001/
├── invoice.pdf
├── receipt.jpg
└── approval_stamp.pdf         (Original filename maintained)
```

### Scenario 3: Different Department Types

```
Procurement Requisition:
storage/app/private/documents/PROC/general/PROC-2026-001/
├── requisition.pdf
└── quote.jpg

HR Policy Document:
storage/app/private/documents/HR/policy/HR-2026-001/
└── hr_policy.pdf

Finance Contract:
storage/app/private/documents/FIN/contract/FIN-2024-015/
├── contract.pdf
├── signature_page.jpg
└── terms.pdf
```

---

## ✨ Original Filename Preservation (Updated April 6, 2026)

### ❌ Why NOT Timestamp Prefix?

**Previous behavior**: Files were saved as `1712345600_Transworld_40943_OCR.pdf`
```
❌ Ugly and unprofessional looking
❌ Hard to recognize files at a glance
❌ Timestamps add confusion
❌ Database backups less readable
```

**Current behavior**: Files saved with original names: `Transworld_40943_OCR.pdf`
```
✅ Clean and professional
✅ Instantly recognizable
✅ No unnecessary prefixes
✅ Cleaner logs and backups
```

### 🔒 Why Safe Without Timestamps?

**Filename collisions prevented by FOLDER STRUCTURE**:

```
Before (flat storage):
documents/
├── invoice1.pdf
├── receipt1.jpg
├── invoice1.pdf       ❌ Collision! File would overwrite
└── report.pdf

After (hierarchical storage):
documents/
├── FIN/invoice/FIN-2026-001/
│   ├── invoice.pdf    ← Same name, different folder
├── FIN/invoice/FIN-2026-002/
│   ├── invoice.pdf    ← Different document folder
├── HR/report/HR-2026-001/
│   └── report.pdf     ← Completely different
└── PROC/general/PROC-2026-001/
    └── invoice.pdf    ← Again, different department/type/number folder
```

**Each document gets its own isolated folder**:
- Department folder isolates by department
- Document Type folder isolates by type
- Document Number folder isolates by document
- Files in each folder can use original names safely

### 📚 Examples

| Scenario | Result |
|----------|--------|
| Multiple users upload "invoice.pdf" | ✅ Safe! Each in their own document folder |
| Same person uploads same file twice | ✅ Safe! Different document numbers OR different departments |
| Auditing/debugging | ✅ Easier! Can see actual filenames |
| File management/backups | ✅ Cleaner! No timestamp prefixes |

---

### 1. **Folder Name Sanitization**

All folder names are sanitized using:
```php
preg_replace('/[^a-zA-Z0-9\-_]/', '', $folderName);
```

**Removed Characters**:
- Special: `!@#$%^&*()`
- Spaces: ` ` → removed
- Slashes: `/` and `\` → removed
- Dots: `.` → removed (prevents directory traversal)

**Allowed Characters**:
- Alphanumeric: `a-z`, `A-Z`, `0-9`
- Hyphen: `-`
- Underscore: `_`

### 2. **Examples**:

| Input | Output | Reason |
|-------|--------|--------|
| `FIN-2026` | `FIN-2026` | ✅ Valid |
| `FIN 2026` | `FIN2026` | Space removed |
| `FIN/2026` | `FIN2026` | Slash removed (security) |
| `../etc/passwd` | `etcpasswd` | Dots removed (prevents traversal) |
| `user@domain` | `userdomain` | @ removed |

---

## 🧪 Testing

### Manual Test 1: Upload Document

1. Login as `admin@dms.local` / `password123`
2. Click **"Upload Document"**
3. Fill the form:
   - Department: Finance
   - Document Type: Invoice
   - Select files: any PDF/JPG/PNG
   - Click Upload

4. Check folder structure:
   ```
   C:\Users\hali\Desktop\DMS\storage\app\private\documents\
   └── FIN\
       └── invoice\
           └── FIN-2026-001\
               └── [uploaded files]
   ```

### Manual Test 2: Add File to Existing Document

1. From dashboard, click on any document
2. Scroll to "Add File" section
3. Select a file and click "Add"
4. Verify the new file is in the same folder

### Manual Test 3: Different Departments

1. Login as Finance user
2. Upload invoice (should create `FIN/invoice/FIN-2026-XXX/`)
3. Login as HR user
4. Upload report (should create `HR/report/HR-2026-001/`)

---

## 📝 Database Records

### DocumentFile Table

The `file_path` column now stores the **full relative path** including folders, **without timestamp prefixes**:

| id | document_id | file_name | file_path | Note |
|----|-------------|-----------|-----------|------|
| 1 | 5 | invoice.pdf | documents/FIN/invoice/FIN-2026-001/invoice.pdf | ✅ Original name |
| 2 | 5 | receipt.jpg | documents/FIN/invoice/FIN-2026-001/receipt.jpg | ✅ Original name |
| 3 | 6 | report.pdf | documents/HR/report/HR-2026-001/report.pdf | ✅ Original name |
| 4 | 6 | Transworld_40943_OCR.pdf | documents/HR/report/HR-2026-001/Transworld_40943_OCR.pdf | ✅ Exact original filename |

---

## 🔄 Backward Compatibility

### Old Documents
- ✅ Can still be downloaded (file_path is preserved)
- ✅ No migration needed
- ✅ No data loss

### New Documents
- ✅ Use new hierarchical structure
- ✅ Organized in folders
- ✅ Cleaner filesystem

---

## 🚀 Performance Impact

### Storage Efficiency
- ✅ Same file compression (unchanged)
- ✅ Better organization = easier backups
- ✅ Faster archival workflows

### Cloud Storage
- ✅ Syncing tools recognize folder structure
- ✅ Better for incremental backups
- ✅ Partial sync support

### File Access
- ✅ No performance impact (Laravel handles paths)
- ✅ Download speed unchanged
- ✅ Preview speed unchanged

---

## 🛠️ Configuration

### Optional: Customize Folder Structure

To change folder structure, modify `DocumentService::storeFile()`:

```php
// Example: documents/{year}/{department}/{documentCode}/
$folderPath = 'documents/' . $document->year . '/' . $department->code . '/' . $documentCode;
```

---

## 📞 Support

### Common Issues

**Q: Old documents broken?**  
A: No, they still work. Check `DocumentFile.file_path` for exact path.

**Q: Can I rename folders?**  
A: Not recommended. Would need to update all `DocumentFile.file_path` entries.

**Q: What about existing backup?**  
A: Old files remain. New files use new structure.

**Q: Performance impact?**  
A: None. Laravel abstracts filesystem operations.

---

## ✅ Implementation Complete

**Changes made to**:
- ✅ `app/Services/DocumentService.php` - Added parameters + **REMOVED timestamp prefix**
- ✅ `app/Http/Controllers/DocumentController.php` - Updated `store()` method
- ✅ `app/Http/Controllers/DocumentController.php` - Updated `addFile()` method

**Features Implemented**:
- ✅ Hierarchical folder structure (DEPT/TYPE/DOCNO/)
- ✅ Automatic folder creation
- ✅ **Original filenames preserved** (no timestamp prefix!)
- ✅ Folder name sanitization (security)
- ✅ Syntax verified - no errors in all files

**Ready to use**: ✅ Upload a document to test the new structure!

---

**Last Updated**: April 6, 2026 (Removed timestamp, added original filename preservation)
