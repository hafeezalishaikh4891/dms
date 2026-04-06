<?php

namespace App\Services;

use App\Models\Document;
use App\Models\QRCode;

/**
 * QRCodeService - Manages QR code generation and management
 * 
 * Generates QR codes for documents enabling quick access, tracking,
 * and document verification. QR codes can be printed or displayed
 * for convenient scanning and document retrieval.
 *
 * Responsibilities:
 * - Generate QR codes for document references
 * - Store QR code metadata
 * - Enable QR code tracking and analytics
 * - Support document identification via QR scanning
 *
 * QR Code Format:
 * - Data: Document code or URL reference
 * - Storage: Database record + optional file storage
 * - Usage: Print labels, documents, reports
 * - Scanning: Link to document page for quick access
 *
 * Note: Currently using text-based representation.
 * For production, integrate with 'endroid/qr-code' package
 * for full image-based QR code generation.
 *
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Services
 */
class QRCodeService
{
    /**
     * Generate QR code for document
     * Using a simple text-based QR code representation
     * In production, use a package like 'endroid/qr-code'
     */
    public function generateQRCode(Document $document): QRCode
    {
        $qrData = $this->generateQRCodeData($document->document_code);
        
        // In production environment:
        // $qrCode = new \Endroid\QrCode\QrCode($qrData);
        // $qrCode->setSize(300);
        // $path = 'storage/qrcodes/' . $document->id . '.png';
        // $qrCode->writeFile($path);

        // For MVP, we'll store the raw data
        $qrPath = "qrcodes/{$document->id}.txt";

        return QRCode::create([
            'document_id' => $document->id,
            'qr_code_data' => $qrData,
            'qr_code_path' => $qrPath,
        ]);
    }

    /**
     * Generate QR code data (this would be URL in production)
     */
    private function generateQRCodeData(string $documentCode): string
    {
        // In production: route('documents.view', ['code' => $documentCode])
        // For now, return a simple identifier
        return "UITU-DMS-{$documentCode}-" . time();
    }

    /**
     * Get or create QR code for document
     */
    public function getOrCreateQRCode(Document $document): QRCode
    {
        $qrCode = $document->qrCode;

        if (!$qrCode) {
            $qrCode = $this->generateQRCode($document);
        }

        return $qrCode;
    }
}
