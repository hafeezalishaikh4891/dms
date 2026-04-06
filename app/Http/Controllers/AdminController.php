<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Document;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * AdminController - Manages administrative dashboard and operations
 * 
 * Provides comprehensive administrative functionality including:
 * - Dashboard with system statistics and analytics
 * - User management and role assignment
 * - Department management
 * - Audit log viewing and reporting
 * - Document export functionality
 * 
 * This controller enforces admin-only access through middleware and
 * provides system-wide insights and management capabilities.
 * 
 * @author Hafeez Ali
 * @version 1.0.0
 * @package App\Http\Controllers
 */
class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
            'total_documents' => Document::count(),
            'total_departments' => Department::count(),
            'total_audit_logs' => AuditLog::count(),
        ];

        // Documents by department
        $documentsByDepartment = Department::withCount('documents')
            ->orderByDesc('documents_count')
            ->get();

        // Recent audit logs
        $recentAuditLogs = AuditLog::with('user', 'document')
            ->latest()
            ->limit(10)
            ->get();

        // Users by role
        $usersByRole = User::with('roles')
            ->get()
            ->groupBy(function ($user) {
                return $user->roles->first()?->name ?? 'No Role';
            })
            ->map(function ($group) {
                return $group->count();
            });

        // Document stats by year
        $documentsByYear = Document::selectRaw('year, COUNT(*) as count')
            ->groupBy('year')
            ->orderByDesc('year')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'documentsByDepartment',
            'recentAuditLogs',
            'usersByRole',
            'documentsByYear'
        ));
    }

    /**
     * Manage users
     */
    public function manageUsers()
    {
        $users = User::with('department', 'roles')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Edit user
     */
    public function editUser(User $user)
    {
        $departments = Department::all();
        $roles = \Spatie\Permission\Models\Role::all();

        return view('admin.users.edit', compact('user', 'departments', 'roles'));
    }

    /**
     * Update user
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'department_id' => ['required', 'exists:departments,id'],
            'is_active' => ['boolean'],
            'roles' => ['array'],
        ]);

        $user->update($validated);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    /**
     * View audit logs
     */
    public function auditLogs(Request $request)
    {
        $query = AuditLog::with('user', 'document');

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $auditLogs = $query->latest()->paginate(50);
        $users = User::all();
        $actions = AuditLog::distinct()->pluck('action');

        return view('admin.audit-logs', compact('auditLogs', 'users', 'actions'));
    }

    /**
     * Export documents to Excel
     */
    public function exportDocuments()
    {
        $fileName = 'documents_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            // Open output stream for large file export
            $handle = fopen('php://output', 'w');

            // Write CSV header
            fputcsv($handle, ['Document Code', 'Title', 'Department', 'Type', 'Year', 'Uploaded By', 'Upload Date', 'File Count']);

            // Stream documents in chunks (1000 at a time) to minimize memory usage
            Document::with('department', 'uploadedBy', 'files')
                ->latest()
                ->chunk(1000, function ($documents) use ($handle) {
                    foreach ($documents as $doc) {
                        fputcsv($handle, [
                            $doc->document_code,
                            $doc->title,
                            $doc->department->name ?? 'N/A',
                            $doc->document_type,
                            $doc->year,
                            $doc->uploadedBy->name ?? 'N/A',
                            $doc->created_at->format('Y-m-d H:i:s'),
                            $doc->files->count(),
                        ]);

                        // Flush output buffer periodically to prevent memory buildup
                        if (ob_get_level() > 0) {
                            ob_flush();
                            flush();
                        }
                    }
                });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Update department
     */
    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:departments,name,' . $department->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $department->update($validated);

        // Create audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'update_department',
            'table_name' => 'departments',
            'record_id' => $department->id,
            'old_values' => null,
            'new_values' => json_encode($validated),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'Department updated successfully!');
    }

    /**
     * Delete department
     */
    public function destroyDepartment(Request $request, Department $department)
    {
        // Check if department has users or documents
        if ($department->users()->exists()) {
            return back()->with('error', 'Cannot delete department with assigned users!');
        }

        if ($department->documents()->exists()) {
            return back()->with('error', 'Cannot delete department with documents!');
        }

        $deptName = $department->name;
        $department->delete();

        // Create audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_department',
            'table_name' => 'departments',
            'record_id' => $department->id,
            'old_values' => json_encode(['name' => $deptName]),
            'new_values' => null,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'Department deleted successfully!');
    }

    /**
     * Show department management page
     */
    public function indexDepartments()
    {
        $departments = Department::withCount('users', 'documents')
            ->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Store new department
     */
    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:departments,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        // Auto-generate code from department name (first letter of each word, uppercase)
        $words = explode(' ', $validated['name']);
        $code = strtoupper(implode('', array_map(fn($word) => substr($word, 0, 1), $words)));

        $department = Department::create([
            'name' => $validated['name'],
            'code' => $code,
            'description' => $validated['description'],
        ]);

        // Create audit log
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'create_department',
            'table_name' => 'departments',
            'record_id' => $department->id,
            'old_values' => null,
            'new_values' => json_encode($validated),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'Department created successfully!');
    }
}
