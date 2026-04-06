<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Document Model - Represents institutional documents
 * 
 * Core model for the document management system. Each document represents
 * an institutional record with metadata, classification, and access control.
 * Supports soft deletion for data integrity and audit purposes.
 *
 * Key Features:
 * - Unique document code generation (format: XXXXX-YYYY-NNN)
 * - Multi-file support through DocumentFile relationship
 * - Department-based organization
 * - Flexible document typing system
 * - Visibility control for role-based access
 * - Soft deletion with audit trail
 *
 * Relationships:
 * - department: Document belongs to one department
 * - uploadedBy: Document belongs to one user (uploader)
 * - files: Document has many document files
 * - auditLogs: Document has many audit log entries
 * - qrCode: Document has one QR code
 *
 * Document Types (Constant DOCUMENT_TYPES):
 * - general: General administrative document
 * - invoice: Financial invoice
 * - contract: Contractual agreement
 * - report: Official report
 * - policy: Institutional policy
 * - procedure: Standard operating procedure
 * - other: Other document types
 *
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Models
 */
class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_code',
        'department_id',
        'year',
        'document_date',
        'document_type',
        'title',
        'description',
        'uploaded_by',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'is_visible',
        'sequence',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'file_size' => 'integer',
        'year' => 'integer',
        'sequence' => 'integer',
        'document_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    const DOCUMENT_TYPES = [
        'general' => 'General',
        'invoice' => 'Invoice',
        'contract' => 'Contract',
        'report' => 'Report',
        'policy' => 'Policy',
        'procedure' => 'Procedure',
        'other' => 'Other',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function qrCode()
    {
        return $this->hasOne(QRCode::class);
    }

    public function files()
    {
        return $this->hasMany(DocumentFile::class)->orderBy('sequence');
    }

    public function getDocumentTypeLabel()
    {
        return self::DOCUMENT_TYPES[$this->document_type] ?? $this->document_type;
    }

    public function getFullDocumentCodeAttribute()
    {
        return $this->document_code;
    }
}
