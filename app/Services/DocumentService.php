<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Department;
use Carbon\Carbon;

/**
 * DocumentService - Core business logic for document operations
 * 
 * Handles all document-related business operations including:
 * - Unique document code generation following institutional standards
 * - File validation and security checks
 * - File compression for storage optimization
 * - Document metadata management
 * - File handling and organization
 *
 * This service encapsulates document logic separate from controllers,
 * following the Single Responsibility Principle and enabling testing.
 *
 * Features:
 * - Automatic sequential code generation (DEPT-YEAR-#)
 * - Input validation and file type checking
 * - Compression of images (PNG, JPEG)
 * - Storage security and encryption
 * - Proper error handling and reporting
 *
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Services
 */
class DocumentService
{
    /**
     * Generate unique document code
     * Format: {DEPT_CODE}-{YEAR}-{AUTO_INCREMENT}
     * Example: FIN-2026-001
     */
    public function generateDocumentCode(Department $department, int $year): string
    {
        // Get the highest sequence number for this department and year (excluding soft-deleted)
        $lastDocument = Document::where('department_id', $department->id)
            ->where('year', $year)
            ->whereNull('deleted_at')
            ->orderByRaw("CAST(SUBSTRING_INDEX(document_code, '-', -1) AS UNSIGNED) DESC")
            ->first();

        $sequence = $lastDocument ? intval(substr($lastDocument->document_code, -3)) + 1 : 1;
        $sequence = str_pad($sequence, 3, '0', STR_PAD_LEFT);

        $code = "{$department->code}-{$year}-{$sequence}";
        
        // Ensure uniqueness by checking if code already exists
        $attempt = 1;
        while (Document::where('document_code', $code)->exists() && $attempt < 100) {
            $sequence = str_pad(intval($sequence) + 1, 3, '0', STR_PAD_LEFT);
            $code = "{$department->code}-{$year}-{$sequence}";
            $attempt++;
        }

        return $code;
    }

    /**
     * Validate uploaded file
     */
    public function validateUpload($file): array
    {
        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        $maxSize = 50 * 1024 * 1024; // 50MB

        $errors = [];

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            $errors[] = 'Only PDF, JPG, and PNG files are allowed.';
        }

        if ($file->getSize() > $maxSize) {
            $errors[] = 'File size exceeds 50MB limit.';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Store uploaded file securely with hierarchical folder structure
     * Organizes files as: documents/{department}/{documentType}/{documentCode}/
     * Uses GD for images and Ghostscript for PDFs
     * 
     * @param $file The uploaded file
     * @param string $departmentCode Department code (e.g., 'FIN', 'HR')
     * @param string $documentType Document type (e.g., 'invoice', 'contract')
     * @param string $documentCode Document code (e.g., 'FIN-2026-001')
     * @return string The relative file path
     */
    public function storeFile($file, string $departmentCode = '', string $documentType = '', string $documentCode = ''): string
    {
        // Preserve original filename for storage
        $originalFileName = $file->getClientOriginalName();
        
        // Create temporary unique filename for compression operations only
        $tempFileName = time() . '_' . str_replace(' ', '_', $originalFileName);
        
        $mimeType = $file->getMimeType();
        $tempPath = $file->getRealPath();
        
        // Get original file size before compression
        $originalSize = filesize($tempPath);
        
        // Check if file is JPEG or PNG (supported by GD)
        $isJpeg = in_array($mimeType, ['image/jpeg', 'image/jpg']);
        $isPng = $mimeType === 'image/png';
        $isPdf = $mimeType === 'application/pdf';
        
        if ($isJpeg || $isPng) {
            $this->compressImage($tempFileName, $tempPath, $isJpeg, $originalSize);
        } elseif ($isPdf) {
            $this->compressPdf($tempFileName, $tempPath, $originalSize);
        }
        
        // Build directory path: documents/{department}/{documentType}/{documentCode}/
        // Sanitize each folder name to remove special characters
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
        
        // Store the file with ORIGINAL FILENAME (no timestamp prefix)
        // Filename collisions prevented by hierarchical folder structure
        $filePath = $file->storeAs($folderPath, $originalFileName, 'private');

        return $filePath;
    }

    /**
     * Compress image file using GD library
     */
    private function compressImage(string $fileName, string $tempPath, bool $isJpeg, int $originalSize): void
    {
        try {
            // Load image from uploaded file
            if ($isJpeg) {
                $image = imagecreatefromjpeg($tempPath);
                $quality = 60; // 0-100: lower = more compression
            } else {
                $image = imagecreatefrompng($tempPath);
                
                // Convert to palette (256 colors) for further compression
                if (imagecolorstotal($image) > 256 || $image !== false) {
                    imagetruecolortopalette($image, true, 256);
                }
                $quality = 9; // 0-9: 9 is maximum compression
            }
            
            if ($image !== false) {
                // Create a temp file for compression
                $compressedPath = sys_get_temp_dir() . '/' . uniqid('compress_') . '.' . ($isJpeg ? 'jpg' : 'png');
                
                // Save heavily compressed image
                if ($isJpeg) {
                    imagejpeg($image, $compressedPath, $quality);
                } else {
                    imagepng($image, $compressedPath, $quality);
                }
                
                imagedestroy($image);
                
                // Replace original with compressed version
                if (file_exists($compressedPath) && filesize($compressedPath) > 0) {
                    copy($compressedPath, $tempPath);
                    unlink($compressedPath);
                    
                    $newSize = filesize($tempPath);
                    $reduction = round((1 - $newSize / $originalSize) * 100, 2);
                    
                    \Log::info("Image compressed: $fileName | Original: " . round($originalSize/1024/1024, 2) . "MB | Compressed: " . round($newSize/1024/1024, 2) . "MB | Reduction: {$reduction}%");
                }
            }
        } catch (\Exception $e) {
            \Log::warning("Image compression failed for $fileName: " . $e->getMessage());
        }
    }

    /**
     * Compress PDF using Ghostscript
     * NOTE: PDFs are already compressed formats. Re-compressing often increases size.
     * This method is disabled to prevent file bloat.
     */
    private function compressPdf(string $fileName, string $tempPath, int $originalSize): void
    {
        // PDFs are already in compressed format
        // Attempting to compress them further (especially with Ghostscript)
        // often increases file size due to re-encoding overhead
        // So we skip PDF compression and store the original file
        
        \Log::info("PDF stored as-is (no compression): $fileName | Original size: " . round($originalSize/1024/1024, 2) . "MB");
    }

    /**
     * Get file size in human-readable format
     */
    public function formatFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = (float)$bytes;
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * Calculate compression ratio for a file
     */
    public function getCompressionRatio($originalSize, $compressedSize): float
    {
        if ($originalSize == 0) return 0;
        return round((1 - ($compressedSize / $originalSize)) * 100, 2);
    }

    /**
     * Get detailed compression statistics
     */
    public function getCompressionStats($originalSize, $compressedSize): array
    {
        $saved = $originalSize - $compressedSize;
        $percentage = ($originalSize > 0) ? ($saved / $originalSize) * 100 : 0;

        return [
            'original_size' => $this->formatFileSize($originalSize),
            'compressed_size' => $this->formatFileSize($compressedSize),
            'space_saved' => $this->formatFileSize($saved),
            'percentage_saved' => round($percentage, 2),
            'bytes_saved' => $saved,
        ];
    }

    /**
     * Get document by code
     */
    public function getDocumentByCode(string $code)
    {
        return Document::where('document_code', $code)->first();
    }

    /**
     * Check if user can view document
     */
    public function canViewDocument($user, Document $document): bool
    {
        // Admin can view all
        if ($user->hasRole('Admin')) {
            return true;
        }

        // Procurement can view all
        if ($user->hasRole('Procurement')) {
            return true;
        }

        // Finance, HR, Admin can only view if document is visible
        if (!$document->is_visible) {
            return false;
        }

        return true;
    }

    /**
     * Check if user can upload document
     */
    public function canUploadDocument($user): bool
    {
        return $user->hasRole(['Procurement', 'Admin']);
    }

    /**
     * Check if user can delete document
     */
    public function canDeleteDocument($user, Document $document): bool
    {
        // Procurement can delete own documents
        if ($user->hasRole('Procurement') && $document->uploaded_by === $user->id) {
            return true;
        }

        // Admin can delete all
        if ($user->hasRole('Admin')) {
            return true;
        }

        return false;
    }
}
