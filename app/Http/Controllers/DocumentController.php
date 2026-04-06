<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentFile;
use App\Models\DocumentType;
use App\Models\Department;
use App\Models\AuditLog;
use App\Services\DocumentService;
use App\Services\AuditService;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * DocumentController - Manages document operations
 * 
 * Handles all document-related operations including upload, download, preview,
 * editing, deletion, and filtering. This controller manages document lifecycle
 * with proper authorization, audit logging, and file management.
 *
 * Key Responsibilities:
 * - Document listing with advanced filtering and search
 * - Document upload with file validation and compression
 * - Document editing and metadata management
 * - File management (upload, download, preview, delete)
 * - QR code generation for documents
 * - Comprehensive audit trail logging
 * - Role-based access control
 * 
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Http\Controllers
 */
class DocumentController extends Controller
{
    protected $documentService;
    protected $auditService;
    protected $qrCodeService;

    public function __construct(
        DocumentService $documentService,
        AuditService $auditService,
        QRCodeService $qrCodeService
    ) {
        $this->documentService = $documentService;
        $this->auditService = $auditService;
        $this->qrCodeService = $qrCodeService;
    }

    /**
     * Display documents list with search and filters
     */
    public function index(Request $request)
    {
        $query = Document::with('department', 'uploadedBy');

        // Search by document code
        if ($request->filled('search')) {
            $query->where('document_code', 'like', '%' . $request->search . '%');
        }

        // Filter by document type
        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Filter by year
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        // Role-based filtering
        if (!Auth::user()->hasRole(['Admin', 'Procurement'])) {
            $query->where('is_visible', true);
        }

        $documents = $query->latest()->paginate(15);
        
        $departments = Department::all();
        $years = Document::distinct()->pluck('year')->sort()->reverse();
        
        // Get document types for filter
        $dbTypes = DocumentType::where('is_active', true)->ordered()->get();
        $documentTypes = $dbTypes->count() > 0 
            ? $dbTypes->map(fn($t) => ['code' => $t->code, 'name' => $t->name])->toArray()
            : collect(Document::DOCUMENT_TYPES)->map(fn($name, $code) => ['code' => $code, 'name' => $name])->toArray();

        return view('documents.index', compact('documents', 'departments', 'years', 'documentTypes'));
    }

    /**
     * Show upload form
     */
    public function create()
    {
        $this->authorize('upload', Document::class);
        $departments = Department::all();
        // Get active document types from DB, fallback to model constant
        $dbTypes = DocumentType::where('is_active', true)->ordered()->get();
        if ($dbTypes->count() > 0) {
            $documentTypes = $dbTypes->pluck('name', 'code')->toArray();
        } else {
            $documentTypes = Document::DOCUMENT_TYPES;
        }

        return view('documents.create', compact('departments', 'documentTypes'));
    }

    /**
     * Get valid document type codes for validation
     */
    private function getValidDocumentTypeCodes()
    {
        $dbTypes = DocumentType::pluck('code')->toArray();
        return !empty($dbTypes) ? $dbTypes : array_keys(Document::DOCUMENT_TYPES);
    }

    /**
     * Store uploaded document with multiple files
     */
    public function store(Request $request)
    {
        $this->authorize('upload', Document::class);

        $validTypes = implode(',', $this->getValidDocumentTypeCodes());
        $validated = $request->validate([
            'document_code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\-]+$/', 'unique:documents,document_code,NULL,id,deleted_at,NULL'],
            'document_date' => ['required', 'date'],
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:51200'],
            'file_types' => ['required', 'array'],
            'file_types.*' => ['required', 'string', 'max:50'],
            'department_id' => ['required', 'exists:departments,id'],
            'document_type' => ['required', 'string', 'in:' . $validTypes],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        // Validate all files
        foreach ($request->file('files') as $file) {
            $validation = $this->documentService->validateUpload($file);
            if (!$validation['valid']) {
                return back()->withErrors(['files' => implode(' ', $validation['errors'])]);
            }
        }

        $department = Department::findOrFail($validated['department_id']);
        $documentDate = \Carbon\Carbon::parse($validated['document_date']);
        $year = $documentDate->year;

        try {
            // Wrap entire upload process in database transaction
            // This prevents orphaned records if any step fails
            $document = DB::transaction(function () use (
                $validated, $department, $year, $request
            ) {
                // Create document record
                $document = Document::create([
                    'document_code' => $validated['document_code'],
                    'document_date' => $validated['document_date'],
                    'department_id' => $validated['department_id'],
                    'year' => $year,
                    'document_type' => $validated['document_type'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'uploaded_by' => Auth::id(),
                    'file_name' => 'Multiple Files',
                    'file_path' => '',
                    'file_size' => 0,
                    'mime_type' => 'multiple',
                    'is_visible' => true,
                ]);

                // Store each file and create DocumentFile records
                $fileTypes = $validated['file_types'] ?? [];
                foreach ($request->file('files') as $index => $file) {
                    $filePath = $this->documentService->storeFile(
                        $file,
                        $department->code,
                        $validated['document_type'],
                        $document->document_code
                    );
                    
                    DocumentFile::create([
                        'document_id' => $document->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $filePath,
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'file_type' => $fileTypes[$index] ?? 'other',
                        'sequence' => $index,
                    ]);
                }

                // Generate QR code
                $this->qrCodeService->generateQRCode($document);

                // Log audit
                $this->auditService->log(Auth::id(), AuditLog::ACTION_UPLOAD, $document->id,
                    "Uploaded document with " . count($validated['files']) . " files: {$document->document_code}");

                return $document;
            }, 3); // Max retry attempts for deadlock

            return redirect()->route('documents.create')
                ->with('success', 'Document uploaded successfully!')
                ->with('upload_success', true)
                ->with('document_code', $document->document_code)
                ->with('file_count', count($validated['files']));

        } catch (\Exception $e) {
            Log::error('Document upload failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['upload' => 'Upload failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Display document details
     */
    public function show(Document $document)
    {
        // Check authorization
        if (!$this->documentService->canViewDocument(Auth::user(), $document)) {
            abort(403, 'Unauthorized to view this document');
        }

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_VIEW, $document->id);

        $auditLogs = $document->auditLogs()->with('user')->latest()->get();
        $qrCode = $this->qrCodeService->getOrCreateQRCode($document);

        return view('documents.show', compact('document', 'auditLogs', 'qrCode'));
    }

    /**
     * Download document
     */
    public function download(Document $document)
    {
        // Check authorization
        if (!$this->documentService->canViewDocument(Auth::user(), $document)) {
            abort(403, 'Unauthorized to download this document');
        }

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_DOWNLOAD, $document->id);

        // Handle multiple files - create ZIP
        if ($document->mime_type === 'multiple' && $document->files()->count() > 0) {
            return $this->downloadAsZip($document);
        }

        // Handle single file
        if ($document->file_path) {
            return Storage::download('private/' . $document->file_path, $document->file_name);
        }

        // No files available
        return back()->with('error', 'No files available for download');
    }

    /**
     * Download document as ZIP (multiple files)
     */
    private function downloadAsZip(Document $document)
    {
        $zipFileName = $document->document_code . '_' . time() . '.zip';
        $zipPath = storage_path('tmp/' . $zipFileName);

        // Create tmp directory if it doesn't exist
        if (!is_dir(storage_path('tmp'))) {
            mkdir(storage_path('tmp'), 0755, true);
        }

        // Create ZIP archive
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE) === true) {
            // Add all files to ZIP
            foreach ($document->files as $file) {
                $filePath = storage_path('app/private/' . $file->file_path);
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file->file_name);
                }
            }
            $zip->close();

            // Download and delete
            return response()->download($zipPath, $document->document_code . '.zip')->deleteFileAfterSend();
        }

        return back()->with('error', 'Unable to create ZIP file');
    }

    /**
     * Show document preview (PDF/images only)
     */
    public function preview(Document $document)
    {
        // Check authorization
        if (!$this->documentService->canViewDocument(Auth::user(), $document)) {
            abort(403, 'Unauthorized to view this document');
        }

        $filePath = storage_path('app/private/' . $document->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->file($filePath);
    }

    /**
     * Edit document
     */
    public function edit(Document $document)
    {
        $this->authorize('update', $document);

        $departments = Department::all();
        // Get active document types from DB, fallback to model constant
        $dbTypes = DocumentType::where('is_active', true)->ordered()->get();
        if ($dbTypes->count() > 0) {
            $documentTypes = $dbTypes->pluck('name', 'code')->toArray();
        } else {
            $documentTypes = Document::DOCUMENT_TYPES;
        }

        return view('documents.edit', compact('document', 'departments', 'documentTypes'));
    }

    /**
     * Update document
     */
    public function update(Request $request, Document $document)
    {
        $this->authorize('update', $document);

        $validTypes = implode(',', $this->getValidDocumentTypeCodes());
        $validated = $request->validate([
            'document_code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\-]+$/', 'unique:documents,document_code,' . $document->id . ',id,deleted_at,NULL'],
            'document_date' => ['required', 'date'],
            'document_type' => ['required', 'string', 'in:' . $validTypes],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_visible' => ['boolean'],
        ]);

        $document->update($validated);

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_UPDATE, $document->id, 
            "Updated document: {$document->document_code}");

        return redirect()->route('documents.show', $document)->with('success', 'Document updated successfully!');
    }

    /**
     * Delete document
     */
    public function destroy(Document $document)
    {
        $this->authorize('delete', $document);

        // Log audit before deletion
        $this->auditService->log(Auth::id(), AuditLog::ACTION_DELETE, $document->id, 
            "Deleted document: {$document->document_code}");

        // Build the document folder path: documents/{department}/{documentType}/{documentCode}/
        $departmentCode = $document->department->code;
        $documentType = $document->document_type;
        $documentCode = $document->document_code;
        
        // Sanitize folder names (same as in DocumentService::storeFile)
        $folderPath = 'documents';
        $folderPath .= '/' . preg_replace('/[^a-zA-Z0-9\-_]/', '', $departmentCode);
        $folderPath .= '/' . preg_replace('/[^a-zA-Z0-9\-_]/', '', $documentType);
        $folderPath .= '/' . preg_replace('/[^a-zA-Z0-9\-_]/', '', $documentCode);
        
        // Delete all associated files from storage
        foreach ($document->files as $file) {
            Storage::disk('private')->delete($file->file_path);
        }

        // Delete the document folder
        if (Storage::disk('private')->exists($folderPath)) {
            Storage::disk('private')->deleteDirectory($folderPath);
        }

        // Soft delete
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted successfully!');
    }

    /**
     * Add new file to existing document
     */
    public function addFile(Request $request, Document $document)
    {
        $this->authorize('update', $document);

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:51200'],
            'file_type' => ['required', 'string', 'max:50'],
        ]);

        // Validate file
        $validation = $this->documentService->validateUpload($request->file('file'));
        if (!$validation['valid']) {
            return back()->withErrors(['file' => implode(' ', $validation['errors'])]);
        }

        // Store file in same hierarchical structure as document
        $filePath = $this->documentService->storeFile(
            $request->file('file'),
            $document->department->code,        // Department code
            $document->document_type,           // Document type
            $document->document_code            // Document code
        );

        // Get next sequence number
        $sequence = $document->files()->max('sequence') + 1;

        // Create DocumentFile record
        DocumentFile::create([
            'document_id' => $document->id,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $filePath,
            'file_size' => $request->file('file')->getSize(),
            'mime_type' => $request->file('file')->getMimeType(),
            'file_type' => $validated['file_type'],
            'sequence' => $sequence,
        ]);

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_UPDATE, $document->id, 
            "Added file to document: {$document->document_code}");

        return back()->with('success', 'File added successfully!');
    }

    /**
     * Delete specific file from document
     */
    public function deleteFile(Document $document, DocumentFile $file)
    {
        $this->authorize('update', $document);

        // Ensure file belongs to this document
        if ($file->document_id !== $document->id) {
            abort(403, 'Unauthorized to delete this file');
        }

        // Delete from storage
        Storage::disk('private')->delete($file->file_path);

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_UPDATE, $document->id, 
            "Deleted file from document: {$document->document_code}");

        // Delete record (permanent delete, not soft delete)
        $file->forceDelete();

        return back()->with('success', 'File deleted successfully!');
    }

    /**
     * Download specific file
     */
    public function downloadFile(Document $document, DocumentFile $file)
    {
        // Check authorization
        if (!$this->documentService->canViewDocument(Auth::user(), $document)) {
            abort(403, 'Unauthorized to download this file');
        }

        // Ensure file belongs to this document
        if ($file->document_id !== $document->id) {
            abort(403, 'Unauthorized to download this file');
        }

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_DOWNLOAD, $document->id, 
            "Downloaded file: {$file->file_name}");

        return Storage::download('private/' . $file->file_path, $file->file_name);
    }

    public function previewFile(Document $document, DocumentFile $file)
    {
        // Check authorization
        if (!$this->documentService->canViewDocument(Auth::user(), $document)) {
            abort(403, 'Unauthorized to preview this file');
        }

        // Ensure file belongs to this document
        if ($file->document_id !== $document->id) {
            abort(403, 'Unauthorized to preview this file');
        }

        // Log audit
        $this->auditService->log(Auth::id(), AuditLog::ACTION_DOWNLOAD, $document->id, 
            "Previewed file: {$file->file_name}");

        // Return inline for preview (not as attachment)
        return Storage::response('private/' . $file->file_path, $file->file_name, [
            'Content-Disposition' => 'inline; filename="' . $file->file_name . '"'
        ]);
    }
}
