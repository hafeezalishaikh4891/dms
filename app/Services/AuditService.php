<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

/**
 * AuditService - Manages system audit logging and compliance
 * 
 * Provides comprehensive audit trail logging for all document operations,
 * user actions, and system events. Essential for compliance, security,
 * and accountability in institutional document management.
 *
 * Responsibilities:
 * - Log all user actions with timestamp and context
 * - Capture IP address and user agent info
 * - Track document-specific operations
 * - Provide audit report generation
 * - Support compliance and security audits
 *
 * Logged Information:
 * - User ID and action performed
 * - Document context (if applicable)
 * - IP address for security monitoring
 * - User agent for device tracking
 * - Action description for details
 * - Automatic timestamp recording
 *
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Services
 */
class AuditService
{
    /**
     * Log user action
     */
    public function log(int $userId, string $action, ?int $documentId = null, ?string $description = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $userId,
            'document_id' => $documentId,
            'action' => $action,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'description' => $description,
        ]);
    }

    /**
     * Get logs for a specific document
     */
    public function getDocumentLogs(int $documentId)
    {
        return AuditLog::where('document_id', $documentId)
            ->with('user')
            ->latest()
            ->get();
    }

    /**
     * Get logs for specific user
     */
    public function getUserLogs(int $userId, int $limit = 50)
    {
        return AuditLog::where('user_id', $userId)
            ->with('document')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get action summary by document
     */
    public function getDocumentActionSummary(int $documentId)
    {
        return AuditLog::where('document_id', $documentId)
            ->selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->get();
    }
}
