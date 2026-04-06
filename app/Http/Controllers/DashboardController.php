<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Department;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Basic statistics
        $totalDocuments = Document::count();
        $thisYearDocuments = Document::where('year', now()->year)->count();

        // Documents by department
        $documentsByDepartment = Department::withCount('documents')
            ->orderByDesc('documents_count')
            ->get();

        // Recent uploads (visible to user) - FIXED: Already uses eager loading
        $recentUploads = Document::with('department', 'uploadedBy')
            ->latest()
            ->limit(10)
            ->get();

        // User's recent activities - FIXED: Added 'user' to eager loading
        $userActivities = AuditLog::with(['document', 'user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->limit(10)
            ->get();

        // Document statistics
        $documentTypes = Document::selectRaw('document_type, COUNT(*) as count')
            ->groupBy('document_type')
            ->orderByDesc('count')
            ->get();

        // Top documents (by views) - FIXED: Proper eager loading with document
        $topDocuments = Document::whereHas('auditLogs', function ($query) {
                $query->where('action', AuditLog::ACTION_VIEW);
            })
            ->withCount(['auditLogs' => function ($query) {
                $query->where('action', AuditLog::ACTION_VIEW);
            }])
            ->orderByDesc('audit_logs_count')
            ->limit(5)
            ->get();

        // Year-wise statistics
        $yearlyStats = Document::selectRaw('year, COUNT(*) as count')
            ->groupBy('year')
            ->orderByDesc('year')
            ->get();

        return view('dashboard', compact(
            'totalDocuments',
            'thisYearDocuments',
            'documentsByDepartment',
            'recentUploads',
            'userActivities',
            'documentTypes',
            'topDocuments',
            'yearlyStats'
        ));
    }
}
