<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_id',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
        'file_type',
        'sequence',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'sequence' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    const FILE_TYPES = [
        'invoice' => 'Invoice',
        'quote' => 'Quote',
        'approval' => 'Approval',
        'receipt' => 'Receipt',
        'contract' => 'Contract',
        'supporting_doc' => 'Supporting Document',
        'other' => 'Other',
    ];

    /**
     * Get the document that owns this file
     */
    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Get file type label
     */
    public function getFileTypeLabel()
    {
        return self::FILE_TYPES[$this->file_type] ?? $this->file_type;
    }

    /**
     * Get human-readable file size
     */
    public function getReadableFileSize()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
